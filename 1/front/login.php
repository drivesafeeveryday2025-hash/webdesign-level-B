<div class="di">
    <marquee scrolldelay="120" direction="left" style="width:100%; height:36px; line-height:36px;">
        <?php
        $ads = $Ad->all(['sh' => 1]);
        foreach ($ads as $ad) {
            echo htmlspecialchars($ad['text']) . "&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        ?>
    </marquee>
    <form method="post" action="./api/login.php" style="margin-top:40px;">
        <p class="t">管理員登入區</p>
        <p class="cent">帳號 ： <input name="acc" type="text" required></p>
        <p class="cent">密碼 ： <input name="pw" type="password" required></p>
        <p class="cent">
            <input value="送出" type="submit" class="btn">
            <input type="reset" value="清除" class="btn">
        </p>
    </form>
</div>
