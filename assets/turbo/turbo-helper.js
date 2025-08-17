document.addEventListener('turbo:before-fetch-response', (event) => {
    const fetchResponse = event.detail.fetchResponse;
    if (!fetchResponse.succeeded || !fetchResponse.redirected) {
        event.preventDefault();
        Turbo.visit(window.location.href, { action: 'replace' });
    }
});