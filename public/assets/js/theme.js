
(function () {
    const savedTheme = localStorage.getItem('thrift6109_theme') || 'light';

    document.body.classList.toggle(
        'dark-theme',
        savedTheme === 'dark'
    );
})();
