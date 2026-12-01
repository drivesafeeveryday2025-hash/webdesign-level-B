function lo(url) {
    location.href = url;
}

function good(newsId) {
    const body = new URLSearchParams({ news: newsId });
    fetch('./api/good.php', {
        method: 'POST',
        body
    }).then(() => {
        location.reload();
    });
}
