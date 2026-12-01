function lo(url) {
    location.href = url;
}

function del(table, id) {
    fetch('./api/del.php', {
        method: 'POST',
        body: new URLSearchParams({ table, id })
    }).then(() => location.reload());
}

function sw(table, id1, id2) {
    fetch('./api/sw.php', {
        method: 'POST',
        body: new URLSearchParams({ table, id1, id2 })
    }).then(() => location.reload());
}
