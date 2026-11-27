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
        console.log(selected,' selected avlok')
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

    workspace.querySelectorAll('form.dlp-static-form').forEach(function (form) {
        var notice = form.querySelector('.dlp-save-notice');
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
            if (firstMissingSelect(form)) return;
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            announce('Details captured locally; saving is not connected yet.');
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

    document.getElementById('dlpGoBack').addEventListener('click', function () { window.history.back(); });
    document.getElementById('dlpCancel').addEventListener('click', function () { window.history.back(); });
})();
</script>