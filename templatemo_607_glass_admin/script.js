document.addEventListener('DOMContentLoaded', () => {
    console.log("Dashboard GlassAdmin Siap!");
    
    // Logika Theme Toggle Sederhana
    const btn = document.getElementById('theme-toggle');
    btn.addEventListener('click', () => {
        document.body.classList.toggle('light-theme');
    });
});