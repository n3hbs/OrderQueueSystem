document.addEventListener('DOMContentLoaded', () => {
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', () => {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;

        // Optional: Change the icon
        togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
    });
});