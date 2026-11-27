<script>
(function () {
    'use strict';

    var workspace = document.getElementById('dlpWorkspace');
    var sidebar = document.getElementById('dlpSidebar');
    var toggle = document.getElementById('dlpMobileToggle');
    var closeButton = document.getElementById('dlpCloseSidebar');
    var overlay = document.getElementById('dlpSidebarOverlay');
    var fullScreenButton = document.getElementById('dlpFullscreen');
    var mobilePanelTitle = document.getElementById('dlpMobilePanelTitle');
    var navigation = Array.from(sidebar.querySelectorAll('[data-dlp-section]'));
    var panels = Array.from(workspace.querySelectorAll('[data-dlp-panel]'));

    function showPanel(key, updateHistory) {
        var selected = panels.find(function (panel) { return panel.getAttribute('data-dlp-panel') === key; });
        if (!selected) {
            return;
        }

        panels.forEach(function (panel) { panel.hidden = panel !== selected; });
        navigation.forEach(function (item) {
            var active = item.getAttribute('data-dlp-section') === key;
            item.classList.toggle('dlp-nav-active', active);
            if (active) {
                item.setAttribute('aria-current', 'page');
            } else {
                item.removeAttribute('aria-current');
            }
        });

        if (updateHistory) {
            var url = new URL(window.location.href);
            if (key === 'basic') {
                url.searchParams.delete('section');
            } else {
                url.searchParams.set('section', key);
            }
            window.history.pushState(null, '', url.toString());
        }

        var heading = selected.querySelector('h2');
        mobilePanelTitle.textContent = heading.textContent;
        document.title = heading.textContent + ' | Developer Led Project';
        setSidebarOpen(false);
        if (updateHistory) {
            heading.setAttribute('tabindex', '-1');
            heading.focus({ preventScroll: true });
            selected.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function setSidebarOpen(open) {
        workspace.classList.toggle('dlp-sidebar-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            closeButton.focus();
        } else if (document.activeElement === closeButton) {
            toggle.focus();
        }
    }

    toggle.addEventListener('click', function () {
        setSidebarOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    closeButton.addEventListener('click', function () { setSidebarOpen(false); });
    overlay.addEventListener('click', function () { setSidebarOpen(false); });
    navigation.forEach(function (item) {
        var panel = panels.find(function (candidate) {
            return candidate.getAttribute('data-dlp-panel') === item.getAttribute('data-dlp-section');
        });
        if (panel) {
            item.setAttribute('aria-controls', panel.id);
        }
        item.addEventListener('click', function () {
            showPanel(item.getAttribute('data-dlp-section'), true);
        });
    });
    workspace.querySelectorAll('[data-dlp-goto]').forEach(function (button) {
        button.addEventListener('click', function () {
            showPanel(button.getAttribute('data-dlp-goto'), true);
        });
    });
    window.addEventListener('popstate', function () {
        showPanel(new URL(window.location.href).searchParams.get('section') || 'basic', false);
    });
    showPanel(new URL(window.location.href).searchParams.get('section') || 'basic', false);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setSidebarOpen(false);
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992 && toggle.getAttribute('aria-expanded') === 'true') {
            setSidebarOpen(false);
        }
    });

    fullScreenButton.addEventListener('click', function () {
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else if (workspace.closest('.dlp-main-shell').requestFullscreen) {
            workspace.closest('.dlp-main-shell').requestFullscreen();
        }
    });
    document.addEventListener('fullscreenchange', function () {
        var active = !!document.fullscreenElement;
        fullScreenButton.textContent = active ? 'Exit Full Screen' : 'Full Screen';
        fullScreenButton.setAttribute('aria-label', active ? 'Exit full screen' : 'Enter full screen');
    });

    function fileNames(input) {
        return Array.from(input.files).map(function (file) { return file.name; }).join(', ');
    }

    function syncTimelineSummary() {
        var dueSource = document.getElementById('s1DpDueDate');
        var issueSource = document.getElementById('s2DpIssueDate');
        var revisedSource = document.getElementById('s2RevisedDpDate');
        var dueTarget = document.getElementById('dlpDpDueDate');
        var issueTarget = document.getElementById('dlpDpIssueDate');
        var revisedTarget = document.getElementById('dlpRevisedDpDate');
        var delayTarget = document.getElementById('dlpDpDelay');
        if (!dueSource || !issueSource || !revisedSource || !delayTarget) return;

        dueTarget.value = dueSource.value;
        issueTarget.value = issueSource.value;
        revisedTarget.value = revisedSource.value;
        delayTarget.value = '';
        delayTarget.classList.remove('dlp-timeline-overdue');
        if (!dueSource.value) return;

        var due = new Date(dueSource.value + 'T00:00:00');
        var comparison;
        var days;
        if (issueSource.value) {
            comparison = new Date(issueSource.value + 'T00:00:00');
            days = Math.round((comparison - due) / 86400000);
            if (days > 0) {
                delayTarget.value = days + ' days delayed';
                delayTarget.classList.add('dlp-timeline-overdue');
            } else if (days < 0) {
                delayTarget.value = Math.abs(days) + ' days early';
            } else {
                delayTarget.value = 'On time';
            }
            return;
        }

        comparison = new Date();
        comparison.setHours(0, 0, 0, 0);
        days = Math.round((due - comparison) / 86400000);
        if (days >= 0) {
            delayTarget.value = days + ' days remaining';
        } else {
            delayTarget.value = Math.abs(days) + ' days overdue';
            delayTarget.classList.add('dlp-timeline-overdue');
        }
    }

    ['s1DpDueDate', 's2DpIssueDate', 's2RevisedDpDate'].forEach(function (id) {
        var field = document.getElementById(id);
        if (field) field.addEventListener('change', syncTimelineSummary);
    });
    syncTimelineSummary();

    // Delegated so rows added by "+ Add Row" are covered too.
    workspace.addEventListener('change', function (event) {
        var input = event.target;
        if (input.matches('.dlp-file-input')) {
            var label = input.closest('.dlp-upload-box').querySelector('.dlp-file-name');
            if (!label.hasAttribute('data-dlp-hint')) label.setAttribute('data-dlp-hint', label.textContent);
            label.textContent = fileNames(input) || label.getAttribute('data-dlp-hint');
            label.title = fileNames(input);
        } else if (input.matches('.dlp-native-upload')) {
            var cell = input.closest('tr').querySelector('[data-dlp-file-name]');
            if (cell) {
                cell.textContent = fileNames(input) || 'No file';
                cell.title = fileNames(input);
            }
        }
    });

    workspace.querySelectorAll('[data-dlp-tabs]').forEach(function (tabList) {
        var tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));
        function activate(tab) {
            tabs.forEach(function (item) {
                var active = item === tab;
                item.classList.toggle('dlp-tab-active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
                item.tabIndex = active ? 0 : -1;
                document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
            });
        }
        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () { activate(tab); });
            tab.addEventListener('keydown', function (event) {
                if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
                var next = tabs[(index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
                activate(next);
                next.focus();
            });
        });
    });

    workspace.querySelectorAll('[data-dlp-add-row]').forEach(function (button) {
        button.addEventListener('click', function () {
            var template = document.getElementById(button.getAttribute('data-dlp-add-row'));
            var body = document.getElementById(template.getAttribute('data-dlp-target'));
            var row = template.content.firstElementChild.cloneNode(true);
            row.querySelector('[data-dlp-visit-no]').value = 'SV-' + String(body.rows.length + 1).padStart(2, '0');
            body.appendChild(row);
            row.querySelector('input[type="date"]').focus();
        });
    });

    var componentSelect = document.getElementById('svComponent');
    componentSelect.addEventListener('change', function () {
        var option = componentSelect.options[componentSelect.selectedIndex];
        document.getElementById('dlpSvCivilLogHeading').textContent =
            'Site Visit Log' + (componentSelect.value ? ' – ' + option.textContent : '');
    });

    var enhancedRequired = [];
    var hasMultiselect = window.jQuery && typeof window.jQuery.fn.multiselect === 'function';

    function clearSelectError(group) {
        group.classList.remove('dlp-select-invalid');
        var error = group.querySelector('.dlp-select-error');
        if (error) error.remove();
    }

    if (hasMultiselect) {
        window.jQuery(workspace).find('.dlp-form-group select').each(function () {
            var select = this;
            var group = select.closest('.dlp-form-group');
            var label = group.querySelector('label');
            var multiple = select.multiple;
            var placeholder = select.getAttribute('data-dlp-placeholder') ||
                (select.options.length ? select.options[0].textContent.trim() : 'Select');

            window.jQuery(select).multiselect({
                buttonWidth: '100%',
                buttonClass: 'btn btn-default dlp-select-button',
                includeSelectAllOption: multiple,
                enableFiltering: multiple && select.options.length > 8,
                maxHeight: 260,
                numberDisplayed: 2,
                nonSelectedText: placeholder,
                onInitialized: function (original, container) {
                    container.find('button.multiselect').attr('aria-label', label.textContent.trim());
                }
            });

            if (select.required) {
                enhancedRequired.push(select);
                select.required = false;
            }
            select.addEventListener('change', function () { clearSelectError(group); });
        });
    }

    function firstMissingSelect(form) {
        var missing = enhancedRequired.find(function (select) {
            return select.form === form && !select.matches(':disabled') && !select.value;
        });
        if (!missing) return false;
        var group = missing.closest('.dlp-form-group');
        group.classList.add('dlp-select-invalid');
        if (!group.querySelector('.dlp-select-error')) {
            var error = document.createElement('small');
            error.className = 'dlp-select-error';
            error.textContent = 'Please select an option.';
            group.appendChild(error);
        }
        group.querySelector('button.multiselect').focus();
        return true;
    }

    // Hidden blocks are also disabled so their required fields don't block validation.
    function syncConditionals(form) {
        form.querySelectorAll('[data-dlp-when]').forEach(function (block) {
            var checked = form.querySelector('input[name="' + block.getAttribute('data-dlp-when') + '"]:checked');
            var show = !!checked && block.getAttribute('data-dlp-values').split(',').indexOf(checked.value) !== -1;
            block.hidden = !show;
            block.disabled = !show;
        });
    }

    function clearFormErrors($form) {
        $form.find('.dlp-field-error').remove();
        $form.find('[aria-invalid="true"]').removeAttr('aria-invalid');
    }

    function showFieldError($form, name, message) {
        var $field = $form.find('[name="' + name + '"], [name="' + name + '[]"]').first();
        if (!$field.length) return;
        var $target = $field.closest('.dlp-form-group, .dlp-choice');
        if (!$target.length) $target = $field.parent();
        $field.attr('aria-invalid', 'true');
        if (!$target.find('.dlp-field-error').length) {
            window.jQuery('<small class="dlp-field-error"></small>').text(message).appendTo($target);
        }
    }

    function validateWithJquery($form) {
        clearFormErrors($form);
        var valid = true;
        var radioNames = {};

        $form.find(':input[required]:enabled').each(function () {
            var $field = window.jQuery(this);
            var name = this.name;
            if (this.type === 'radio') {
                if (radioNames[name]) return;
                radioNames[name] = true;
                if (!$form.find('input[name="' + name + '"]:checked').length) {
                    showFieldError($form, name, 'Please select an option.');
                    valid = false;
                }
            } else if (!String($field.val() || '').trim()) {
                showFieldError($form, name, 'This field is required.');
                valid = false;
            }
        });

        $form.find('input[type="number"]:enabled').each(function () {
            if (this.value === '') return;
            var value = parseFloat(this.value);
            var min = this.min === '' ? null : parseFloat(this.min);
            var max = this.max === '' ? null : parseFloat(this.max);
            if (isNaN(value) || (min !== null && value < min) || (max !== null && value > max)) {
                showFieldError($form, this.name, min !== null && max !== null
                    ? 'Enter a value between ' + min + ' and ' + max + '.'
                    : 'Enter a valid non-negative number.');
                valid = false;
            }
        });

        $form.find('input[type="file"]:enabled').each(function () {
            var name = this.name.replace(/\[\]$/, '');
            Array.from(this.files).forEach(function (file) {
                if (!/\.(pdf|docx|xlsx|jpe?g|png|dwg|zip)$/i.test(file.name)) {
                    showFieldError($form, name, 'Allowed files: PDF, DOCX, XLSX, JPG, PNG, DWG and ZIP.');
                    valid = false;
                } else if (file.size > 50 * 1024 * 1024) {
                    showFieldError($form, name, 'Each file must be 50 MB or smaller.');
                    valid = false;
                }
            });
        });

        [
            ['dpr_start_date', 'dpr_completion_date'],
            ['tender_published_date', 'tender_closing_date'],
            ['implementation_start_date', 'implementation_completion_date']
        ].forEach(function (pair) {
            var start = $form.find('[name="' + pair[0] + '"]:enabled').val();
            var end = $form.find('[name="' + pair[1] + '"]:enabled').val();
            if (start && end && end < start) {
                showFieldError($form, pair[1], 'This date cannot be before the start date.');
                valid = false;
            }
        });

        if (!valid) {
            var $first = $form.find('[aria-invalid="true"]').first();
            if ($first.length) $first.trigger('focus');
        }
        return valid;
    }

    function updateCsrf(response) {
        if (!response || !response.csrf) return;
        document.querySelectorAll('input[name="' + response.csrf.name + '"]').forEach(function (input) {
            input.value = response.csrf.hash;
            input.defaultValue = response.csrf.hash;
        });
    }

    function applyServerErrors($form, response) {
        clearFormErrors($form);
        if (!response || !response.errors) return;
        Object.keys(response.errors).forEach(function (name) {
            showFieldError($form, name, response.errors[name]);
        });
        var $first = $form.find('[aria-invalid="true"]').first();
        if ($first.length) $first.trigger('focus');
    }

    function markSidebarStageVerified(formId) {
        var stageByForm = {
            dlpStage1Form: 'allotment',
            dlpStage2Form: 'dp-process',
            dlpStage3Form: 'cc-substructure',
            dlpStage4Form: 'plinth-completion',
            dlpStage5Form: 'cc-superstructure',
            dlpStage6Form: 'cc-mepf',
            dlpStage7Form: 'cc-mepf-stage-ii',
            dlpStage8Form: 'occupancy-certificate',
            dlpSvCivilPanel: 'site-visits',
            dlpSvMepfPanel: 'site-visits'
        };
        var key = stageByForm[formId];
        if (!key) return;
        var item = sidebar.querySelector('[data-dlp-section="' + key + '"]');
        if (!item) return;
        item.classList.remove('dlp-review');
        item.classList.add('dlp-complete');
        item.querySelector('.dlp-stage-icon').innerHTML = '<i class="fa fa-check"></i>';
        var status = item.querySelector('small');
        if (!status) {
            status = document.createElement('small');
            item.appendChild(status);
        }
        status.textContent = 'Verified';
    }

    function appendTenderHistory(tender) {
        var $body = window.jQuery('#dlpTenderHistoryBody');
        $body.find('[data-empty-row]').remove();
        var result = tender.tender_successful;
        var status = result === null ? 'Not published' : (String(result) === '1' ? 'Successful' : (String(result) === '2' ? 'In Process' : 'Failed'));
        var badge = String(result) === '1' ? 'success' : (String(result) === '2' ? 'warning' : 'danger');
        var $row = window.jQuery('<tr></tr>');
        window.jQuery('<td></td>').text('Call ' + tender.call_number).appendTo($row);
        window.jQuery('<td></td>').text(tender.tender_code || '—').appendTo($row);
        window.jQuery('<td></td>').text((tender.tender_published_date || '—') + ' / ' + (tender.tender_closing_date || '—')).appendTo($row);
        window.jQuery('<td></td>').text((tender.technical_evaluation_date || '—') + ' / ' + (tender.financial_evaluation_date || '—')).appendTo($row);
        window.jQuery('<td></td>').append(window.jQuery('<span></span>').addClass('dlp-badge dlp-badge-' + badge).text(status)).appendTo($row);
        window.jQuery('<td></td>').text(tender.tender_failed_reason || '—').appendTo($row);
        $body.append($row);
    }

    var persistedFormIds = [
        'dlpBasicForm', 'dlpApprovalForm', 'dlpDprForm', 'dlpTenderForm', 'dlpContractorForm',
        'dlpStage1Form', 'dlpStage2Form', 'dlpStage3Form', 'dlpStage4Form', 'dlpStage5Form',
        'dlpStage6Form', 'dlpStage7Form', 'dlpStage8Form', 'dlpSvCivilPanel', 'dlpSvMepfPanel',
        'dlpLocationForm', 'dlpPhotosForm', 'dlpRemarkForm', 'dlpDocumentsForm'
    ];

    workspace.querySelectorAll('form.dlp-static-form').forEach(function (form) {
        var notice = form.querySelector('.dlp-save-notice');
        var $form = window.jQuery ? window.jQuery(form) : null;
        syncConditionals(form);
        form.addEventListener('change', function (event) {
            if (event.target.type === 'radio') syncConditionals(form);
        });
        function announce(message) {
            if (!notice) return;
            notice.textContent = message;
            notice.hidden = false;
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (persistedFormIds.indexOf(form.id) === -1) {
                announce('Details captured locally; saving is not connected for this section yet.');
                return;
            }
            if (!$form) {
                announce('jQuery is required to save this form.');
                return;
            }
            if (form.id !== 'dlpBasicForm' && !form.querySelector('[name="project_token"]').value) {
                announce('Save Basic Information before saving this section.');
                return;
            }
            if (firstMissingSelect(form)) return;
            if (!validateWithJquery($form)) return;

            var $submit = $form.find('[type="submit"]');
            $submit.prop('disabled', true);
            announce('Saving…');
            window.jQuery.ajax({
                url: form.action,
                method: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                dataType: 'json'
            }).done(function (response) {
                updateCsrf(response);
                clearFormErrors($form);
                announce(response.message);

                if (response.project_token) {
                    document.querySelectorAll('input[name="project_token"]').forEach(function (input) {
                        input.value = response.project_token;
                        input.defaultValue = response.project_token;
                    });
                    window.history.replaceState(null, '', response.project_url);
                }

                if (form.id === 'dlpTenderForm' && response.tenders && response.tenders.length) {
                    appendTenderHistory(response.tenders[response.tenders.length - 1]);
                    form.reset();
                    document.getElementById('tpCallHeading').textContent = 'Tender Process · Call ' + (response.call_number + 1);
                    announce(response.message);
                }
                if (form.id === 'dlpStage1Form' || form.id === 'dlpStage2Form') {
                    syncTimelineSummary();
                }
                markSidebarStageVerified(form.id);
            }).fail(function (xhr) {
                var response = xhr.responseJSON || {};
                updateCsrf(response);
                applyServerErrors($form, response);
                announce(response.message || 'The form could not be saved. Please try again.');
            }).always(function () {
                $submit.prop('disabled', false);
            });
        });

        form.querySelectorAll('[data-dlp-draft]').forEach(function (button) {
            button.addEventListener('click', function () {
                announce('Draft kept locally; saving is not connected yet.');
            });
        });

        form.addEventListener('reset', function () {
            if (notice) notice.hidden = true;
            // Native reset runs after this handler, so sync the custom UI on the next tick.
            window.setTimeout(function () {
                form.querySelectorAll('.dlp-file-name[data-dlp-hint]').forEach(function (label) {
                    label.textContent = label.getAttribute('data-dlp-hint');
                    label.title = '';
                });
                form.querySelectorAll('.dlp-select-invalid').forEach(clearSelectError);
                syncConditionals(form);
                if (hasMultiselect) window.jQuery(form).find('.dlp-form-group select').multiselect('refresh');
            });
        });
    });

    var agreementAmount = document.getElementById('coAgreementAmount');
    var gstPercent = document.getElementById('coGstPercent');
    function updateAgreementTotals() {
        var base = parseFloat(agreementAmount.value);
        var gst = isNaN(base) ? NaN : base * (parseFloat(gstPercent.value) || 0) / 100;
        document.getElementById('coGstAmount').value = isNaN(gst) ? '' : gst.toFixed(2);
        document.getElementById('coTotalAmount').value = isNaN(gst) ? '' : (base + gst).toFixed(2);
    }
    agreementAmount.addEventListener('input', updateAgreementTotals);
    gstPercent.addEventListener('input', updateAgreementTotals);

    var addTenderCall = document.getElementById('dlpAddTenderCall');
    if (addTenderCall) {
        addTenderCall.addEventListener('click', function () {
            var form = document.getElementById('dlpTenderForm');
            form.reset();
            form.querySelector('input[name="tender_published"]').focus();
        });
    }

    document.getElementById('dlpGoBack').addEventListener('click', function () { window.history.back(); });
    document.getElementById('dlpCancel').addEventListener('click', function () { window.history.back(); });
})();
</script>