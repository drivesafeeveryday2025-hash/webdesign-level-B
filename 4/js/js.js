function lo(url) {
    location.href = url;
}

function del(table, id) {
    fetch('./api/del.php', {
        method: 'POST',
        body: new URLSearchParams({ table, id })
    }).then(() => location.reload());
}
