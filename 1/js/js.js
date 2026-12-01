function lo(url) {
    location.replace(url);
}

function op(targetId, containerId, url) {
    const target = document.querySelector(targetId);
    const container = document.querySelector(containerId);
    if (target) {
        target.style.display = 'block';
    }
    if (container && url) {
        fetch(url)
            .then(res => res.text())
            .then(html => {
                container.innerHTML = html;
            });
    }
}

function cl(targetId) {
    const target = document.querySelector(targetId);
    if (target) {
        target.style.display = 'none';
    }
}

function moreSub() {
    const sub = document.getElementById('sub');
    if (!sub) return;
    const row = document.createElement('tr');
    row.innerHTML = '<td><input type="text" name="add_text[]"></td><td><input type="text" name="add_href[]"></td><td></td>';
    sub.appendChild(row);
}
