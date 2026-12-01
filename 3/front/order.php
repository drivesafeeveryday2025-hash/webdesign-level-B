<div id="orderForm" class="rb" style="padding:20px;">
    <h3 class="ct" style="color:#ffd666;">線上訂票</h3>
    <table style="width:420px; margin:20px auto; background:#3d3d3d; border:1px solid #666; padding:12px;">
        <tr>
            <td width="30%">電影：</td>
            <td><select id="movie" style="width:100%;" onchange="getDays()"></select></td>
        </tr>
        <tr>
            <td>日期：</td>
            <td><select id="date" style="width:100%;" onchange="getSessions()"></select></td>
        </tr>
        <tr>
            <td>場次：</td>
            <td><select id="session" style="width:100%;"></select></td>
        </tr>
        <tr>
            <td colspan="2" class="ct" style="padding-top:12px;">
                <button onclick="booking()">確定</button>
                <button onclick="lo('?do=order')">重置</button>
            </td>
        </tr>
    </table>
</div>

<div id="booking" style="display:none;" class="rb"></div>

<script>
const presetId = <?= (int)($_GET['id'] ?? 0) ?>;

function getMovies() {
    fetch('./api/get_movies.php?id=' + presetId)
        .then(r => r.text())
        .then(html => {
            document.getElementById('movie').innerHTML = html;
            getDays();
        });
}

function getDays() {
    const id = document.getElementById('movie').value;
    if (!id) return;
    fetch('./api/get_days.php?id=' + id)
        .then(r => r.text())
        .then(html => {
            document.getElementById('date').innerHTML = html;
            getSessions();
        });
}

function getSessions() {
    const id = document.getElementById('movie').value;
    const date = document.getElementById('date').value;
    if (!id || !date) return;
    fetch('./api/get_sessions.php?id=' + id + '&date=' + encodeURIComponent(date))
        .then(r => r.text())
        .then(html => {
            document.getElementById('session').innerHTML = html;
        });
}

let selectedSeats = [];
function booking() {
    const movie = document.getElementById('movie').value;
    const date = document.getElementById('date').value;
    const session = document.getElementById('session').value;
    if (!movie || !date || !session) {
        alert('請選擇完整電影、日期與場次');
        return;
    }
    selectedSeats = [];
    fetch('./api/get_booking.php', {
        method: 'POST',
        body: new URLSearchParams({ movie, date, session })
    }).then(r => r.text()).then(html => {
        document.getElementById('orderForm').style.display = 'none';
        const bookingEl = document.getElementById('booking');
        bookingEl.innerHTML = html;
        bookingEl.style.display = 'block';
        bindSeatCheckboxes();
    });
}

function bindSeatCheckboxes() {
    document.querySelectorAll('.chk').forEach(chk => {
        chk.addEventListener('change', function () {
            const val = this.value;
            if (this.checked) {
                if (selectedSeats.length >= 4) {
                    alert('最多只能訂購4張票');
                    this.checked = false;
                    return;
                }
                selectedSeats.push(val);
            } else {
                selectedSeats = selectedSeats.filter(s => s !== val);
            }
            document.getElementById('tickets').textContent = selectedSeats.length;
        });
    });
}

function submitOrder(movieName, date, session) {
    if (selectedSeats.length === 0) {
        alert('請至少選擇一個座位');
        return;
    }
    const body = new URLSearchParams({ movie: movieName, date, session });
    selectedSeats.forEach(s => body.append('seats[]', s));
    fetch('./api/order.php', {
        method: 'POST',
        body
    }).then(r => r.text()).then(html => {
        document.getElementById('booking').innerHTML = html;
    });
}

function prevStep() {
    document.getElementById('booking').style.display = 'none';
    document.getElementById('orderForm').style.display = 'block';
}

getMovies();
</script>
