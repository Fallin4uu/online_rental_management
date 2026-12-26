// Shows the result of a form, for example login.html?status=invalid.
// Only the texts below can appear, so a link can never make the page say something else.
const texts = {
    registered: 'Account created! You can now log in.',
    sent: 'Thank you! Your message has been sent.',
    subscribed: 'Thank you for subscribing!',
    invalid: 'Wrong username, email or password.',
    missing: 'Please fill in all the fields correctly.',
    username: 'Please use a username of 3 to 50 letters, numbers or underscores.',
    short: 'Please use a password with at least 8 characters.',
    mismatch: 'The two passwords do not match.',
    exists: 'That username or email is already in use.'
};
const formStatus = new URLSearchParams(location.search).get('status');
if (Object.hasOwn(texts, formStatus)) {
    const good = ['registered', 'sent', 'subscribed'].includes(formStatus);
    const notice = document.createElement('p');
    notice.setAttribute('role', 'status');
    notice.style.cssText = 'padding: 12px; border-radius: 5px; margin: 10px 0; ' + (good ? 'background: #e3f6e8; color: #14532d;' : 'background: #fde8e8; color: #842029;');
    notice.textContent = texts[formStatus];
    const form = document.querySelector('form[method="POST"]');
    form.before(notice);
    notice.scrollIntoView({ block: 'center' });
}
