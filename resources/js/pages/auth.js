// Sign in, register, forgot and reset password

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = button.parentElement.querySelector('input');
    const name = button.dataset.passwordToggle;

    button.addEventListener('click', () => {
        const showing = input.type === 'text';

        input.type = showing ? 'password' : 'text';
        button.querySelector('i').className = showing ? 'fas fa-eye' : 'fas fa-eye-slash';
        button.setAttribute('aria-label', `${showing ? 'Show' : 'Hide'} ${name}`);
        button.setAttribute('aria-pressed', String(!showing));
    });
});

const submit = document.getElementById('submitBtn');

submit?.form.addEventListener('submit', () => {
    submit.classList.add('loading');
    submit.disabled = true;
});
