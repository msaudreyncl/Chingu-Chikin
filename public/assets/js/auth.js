document.querySelectorAll('[data-toggle-pass]').forEach(button => {
    const input = document.getElementById(button.dataset.togglePass);
    if (!input) return;
    const field = input.id === 'password_confirm' ? 'confirmation password' : 'password';
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + field);
    });
});

document.querySelectorAll('[data-caps-hint]').forEach(hint => {
    const input = document.getElementById(hint.dataset.capsHint);
    if (!input) return;
    const check = event => {
        hint.hidden = !event.getModifierState('CapsLock');
    };
    input.addEventListener('keydown', check);
    input.addEventListener('keyup', check);
    input.addEventListener('blur', () => { hint.hidden = true; });
});

const password = document.getElementById('password');
const meter = document.querySelector('.au-meter');
const strengthLabel = document.getElementById('pwLabel');
if (password && meter && strengthLabel) {
    const updateStrength = () => {
        const value = password.value;
        let level = 0;
        if (value.length) {
            level = value.length < 8 ? 1 : 2;
            if (level >= 2) {
                if (/[a-z]/.test(value) && /[A-Z]/.test(value) && /\d/.test(value)) level++;
                if (value.length >= 12 || /[^A-Za-z0-9]/.test(value)) level++;
            }
        }
        meter.dataset.level = String(level);
        strengthLabel.textContent = ['', 'Too short', 'Okay', 'Good', 'Strong'][level];
    };
    meter.hidden = false;
    password.addEventListener('input', updateStrength);
    updateStrength();
}

const confirmation = document.getElementById('password_confirm');
const match = document.getElementById('pwMatch');
if (password && confirmation && match) {
    const checkMatch = () => {
        const matches = confirmation.value === password.value;
        match.textContent = confirmation.value ? (matches ? 'Passwords match' : 'Passwords do not match yet') : '';
        match.className = 'au-hint' + (confirmation.value ? (matches ? ' is-ok' : ' is-bad') : '');
    };
    password.addEventListener('input', checkMatch);
    confirmation.addEventListener('input', checkMatch);
    checkMatch();
}
