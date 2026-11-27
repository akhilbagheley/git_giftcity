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
    workspace.querySelectorAll('[data-dlp-next]').forEach(function (button) {
        button.addEventListener('click', function () {
            var current = navigation.findIndex(function (item) {
                return item.getAttribute('data-dlp-section') === button.getAttribute('data-dlp-next');
            });
            if (current >= 0 && current + 1 < navigation.length) {
                showPanel(navigation[current + 1].getAttribute('data-dlp-section'), true);
            }
        });
    });
    workspace.querySelectorAll('[data-dlp-previous]').forEach(function (button) {
        button.addEventListener('click', function () {
            var current = navigation.findIndex(function (item) {
                return item.getAttribute('data-dlp-section') === button.getAttribute('data-dlp-previous');
            });
            if (current > 0) {
                showPanel(navigation[current - 1].getAttribute('data-dlp-section'), true);
            }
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

    ['dlpProfilePhoto', 'dlpPccLetter'].forEach(function (id) {
        var input = document.getElementById(id);
        var name = document.getElementById(id + 'Name');
        input.addEventListener('change', function () {
            name.textContent = input.files.length ? input.files[0].name : 'No file selected';
        });
    });

    workspace.querySelectorAll('.dlp-native-upload').forEach(function (input) {
        var display = input.closest('.dlp-document-row').querySelector('[data-dlp-file-name]');
        input.addEventListener('change', function () {
            var names = Array.from(input.files).map(function (file) { return file.name; });
            display.textContent = names.length ? names.join(', ') : 'No file selected';
            display.title = names.join(', ');
        });
    });

    document.getElementById('dlpUploadDocument').addEventListener('click', function () {
        var fileInput = document.getElementById('dlpRecordDocument');
        var status = document.getElementById('dlpDocumentUploadStatus');
        status.hidden = false;
        status.textContent = fileInput.files.length ?
            'File selected locally. Upload is not connected yet.' : 'Choose a file before uploading.';
        if (!fileInput.files.length) fileInput.focus();
    });

    var projectForm = document.getElementById('developerLeadProjectForm');
    var missingEnhancedSelect = false;
    if (window.jQuery && typeof window.jQuery.fn.multiselect === 'function') {
        var $ = window.jQuery;
        var enhancedRequired = [];

        $(workspace).find('.dlp-form-group select').each(function () {
            var select = this;
            var group = select.closest('.dlp-form-group');
            var label = group.querySelector('label');
            var multiple = select.multiple;
            var placeholder = select.getAttribute('data-dlp-placeholder') ||
                (select.options.length ? select.options[0].textContent.trim() : 'Select');

            $(select).multiselect({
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
            select.addEventListener('change', function () {
                group.classList.remove('dlp-select-invalid');
                var error = group.querySelector('.dlp-select-error');
                if (error) error.remove();
            });
        });

        projectForm.addEventListener('submit', function (event) {
            var missing = enhancedRequired.find(function (select) { return !select.value; });
            missingEnhancedSelect = !!missing;
            if (!missing) return;

            event.preventDefault();
            var group = missing.closest('.dlp-form-group');
            group.classList.add('dlp-select-invalid');
            if (!group.querySelector('.dlp-select-error')) {
                var error = document.createElement('small');
                error.className = 'dlp-select-error';
                error.textContent = 'Please select an option.';
                group.appendChild(error);
            }
            group.querySelector('button.multiselect').focus();
        });
    }

    projectForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (missingEnhancedSelect) return;
        if (!projectForm.checkValidity()) {
            projectForm.reportValidity();
            return;
        }
        document.getElementById('dlpSaveNotice').hidden = false;
    });

    document.getElementById('dlpGoBack').addEventListener('click', function () { window.history.back(); });
    document.getElementById('dlpCancel').addEventListener('click', function () { window.history.back(); });
})();
</script>