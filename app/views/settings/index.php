
<div class="page-content">

    <div class="page-header">
        <div>
            <h2>Settings</h2>
            <p>Customize the appearance of your Thrift6109 application.</p>
        </div>
    </div>

    <div class="settings-section">

        <div class="settings-section-header">
            <div>
                <h3><i class="bi bi-palette"></i> Appearance</h3>
                <p>Choose how your inventory management system looks.</p>
            </div>
        </div>

        <div class="settings-theme-options">

            <!-- Light Theme -->
            <label class="settings-theme-card" for="lightTheme">

                <input
                    type="radio"
                    name="theme"
                    id="lightTheme"
                    value="light"
                >

                <div class="settings-theme-preview light-preview">
                    <div class="preview-sidebar"></div>
                    <div class="preview-content">
                        <div class="preview-header"></div>
                        <div class="preview-card"></div>
                        <div class="preview-card"></div>
                    </div>
                </div>

                <div class="settings-theme-info">
                    <div>
                        <h4>Light Mode</h4>
                        <p>Clean and bright appearance.</p>
                    </div>
                    <i class="bi bi-sun"></i>
                </div>

            </label>

            <!-- Dark Theme -->
            <label class="settings-theme-card" for="darkTheme">

                <input
                    type="radio"
                    name="theme"
                    id="darkTheme"
                    value="dark"
                >

                <div class="settings-theme-preview dark-preview">
                    <div class="preview-sidebar"></div>
                    <div class="preview-content">
                        <div class="preview-header"></div>
                        <div class="preview-card"></div>
                        <div class="preview-card"></div>
                    </div>
                </div>

                <div class="settings-theme-info">
                    <div>
                        <h4>Dark Mode</h4>
                        <p>Comfortable appearance in low light.</p>
                    </div>
                    <i class="bi bi-moon"></i>
                </div>

            </label>

        </div>

        <div class="settings-actions">
            <button type="button" id="resetTheme" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset to Default
            </button>

            <span id="themeStatus" class="settings-status">
                Default appearance: Light Mode
            </span>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const lightTheme = document.getElementById('lightTheme');
    const darkTheme = document.getElementById('darkTheme');
    const resetButton = document.getElementById('resetTheme');
    const status = document.getElementById('themeStatus');

    function applyTheme(theme) {
        document.body.classList.toggle('dark-theme', theme === 'dark');

        if (lightTheme) lightTheme.checked = theme === 'light';
        if (darkTheme) darkTheme.checked = theme === 'dark';

        localStorage.setItem('thrift6109_theme', theme);

        status.textContent = theme === 'dark'
            ? 'Current appearance: Dark Mode'
            : 'Current appearance: Light Mode';
    }

    const savedTheme = localStorage.getItem('thrift6109_theme') || 'light';

    applyTheme(savedTheme);

    lightTheme.addEventListener('change', function () {
        if (this.checked) applyTheme('light');
    });

    darkTheme.addEventListener('change', function () {
        if (this.checked) applyTheme('dark');
    });

    resetButton.addEventListener('click', function () {
        applyTheme('light');
    });

});
</script>
