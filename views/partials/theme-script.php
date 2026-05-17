<script>
    (() => {
        const toggleBtn = document.getElementById('theme-toggle');
        const body = document.body;

        if (!toggleBtn) {
            return;
        }

        const icon = toggleBtn.querySelector('.theme-icon');
        const label = toggleBtn.querySelector('.theme-label');

        const applyTheme = (theme) => {
            const isDark = theme === 'dark';
            body.classList.toggle('dark-mode', isDark);
            toggleBtn.setAttribute('aria-label', isDark ? 'Chuyển giao diện sáng' : 'Chuyển giao diện tối');
            toggleBtn.dataset.theme = isDark ? 'dark' : 'light';
            icon.innerHTML = isDark ? '&#9728;' : '&#9790;';
            label.textContent = isDark ? 'Light' : 'Dark';
        };

        applyTheme(localStorage.getItem('theme') || 'light');

        toggleBtn.addEventListener('click', () => {
            const nextTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
            localStorage.setItem('theme', nextTheme);
            applyTheme(nextTheme);
        });
    })();
</script>
