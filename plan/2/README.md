# 題組二：健康促進網社群平台（17300-102202）— 逐步實作指南

- 對應專案程式：[2/](file:///d:/tempA/webdesign/2/)
- 參考 PDF 頁數：第 39–55 頁（測試時間 240 分鐘）
- 實作檔案索引：[base.php](file:///d:/tempA/webdesign/2/base.php) | [index.php](file:///d:/tempA/webdesign/2/index.php) | [back.php](file:///d:/tempA/webdesign/2/back.php) | [db_q2.sql](file:///d:/tempA/webdesign/2/db_q2.sql)

---

## 第一步：清點考場「素材」資料夾提供什麼

| 類別 | 檔案名稱 | 用途 |
| :--- | :--- | :--- |
| **文書檔** | `02A01.txt`（主選單）、`02A02.txt`（頁籤項目） | 前台選單與首頁 4 頁籤名稱 |
| **文章檔** | `02A03.txt`（健康新知）、`02A04.txt`（菸害防治）、`02A05.txt`（癌症防治）、`02A06.txt`（慢性病防治） | 首頁頁籤、分類網誌與最新文章資料庫內容 |
| **問卷/帳號** | `02A07.txt`（問卷調查題目）、`02A08.txt`（測試用帳號） | 問卷預設題目選項與測試會員帳密 |
| **圖形檔** | `02B01.jpg`（標題圖）、`02B02.jpg`（QR Code）、`02B03.jpg`（圖示-讚）、`02B04.png`（背景圖） | 版面圖片與人氣「讚」圖示 |
| **版型檔** | `02P01.htm`（首頁版型） | 切出 `index.php` 與 `back.php` |
| **函式庫** | `jQuery 1.8.3`（含）以上 | AJAX 驗證、展開文章、按讚、彈出視窗 |

---

## 第二步：Step-by-Step 完成試題動作要求（對照 PDF 八、動作要求）

### Step 1：資料夾、版型與資料庫 `（一）～（五）、（八）`
1. **建立目錄與 5 張資料表（見 [2/db_q2.sql](file:///d:/tempA/webdesign/2/db_q2.sql)）：**
   - `total` (`id, date, total`) — 記錄每日瀏覽人次
   - `user` (`id, acc, pw, email`) — 預設匯入 `admin/1234`、`test/5678`、`mem01/mem01`、`mem02/mem02`（依 `02A08.txt`）
   - `news` (`id, title, text, type, good, sh`) — `type` 1~4 分別為健康新知/菸害防制/癌症防治/慢性病防治
   - `que` (`id, text, subject_id, count`) — 題目（`subject_id=0`）與選項（`subject_id=題目id`）
   - `log` (`id, news, user`) — 記錄會員按讚歷史
2. **撰寫 [2/base.php](file:///d:/tempA/webdesign/2/base.php)：**
   - 加入 `sum($col)` 方便統計累積瀏覽人次。
   - 若 `!isset($_SESSION['visited'])`：找今日日期 `date("Y-m-d")` 的 `total` 列，有就 `+1`，沒有就新增一筆今日 `total=1`。
3. **建置網站標題區、主選單、跑馬燈、頁尾（見 [2/index.php](file:///d:/tempA/webdesign/2/index.php)）：**
   - 左上角顯示：`mm 月 dd 號 l | 今日瀏覽: X | 累積瀏覽: Y`（系統改日期重整會自動變）。
   - 標題圖 `02B01.jpg` 設替代文字「健康促進網－回首頁」；右上角「回首頁」。
   - 主選單 5 項（`02A01.txt`）：分類網誌、最新文章、人氣文章、講座訊息、問卷調查（背景 `02B04.png`）。
   - 跑馬燈文字（由右至左）：`請民眾踴躍投稿電子報，讓電子報成為大家相互交流、分享的園地！詳見最新文章`。
   - 頁尾第一列置中：`本網站建議使用：IE9.0以上版本，1024 x 768 pixels 以上觀賞瀏覽 ， Copyright © <?= date("Y") ?>健康促進網社群平台 All Right Reserved`（西元年為應檢當日年份）；第二列靠右：`服務信箱：health@test.labor.gov.tw` + `02B02.jpg`。

---

### Step 2：會員登入、註冊與忘記密碼 `（六）、（九）、（十）`
1. **登入（[2/front/login.php](file:///d:/tempA/webdesign/2/front/login.php)）：**
   - 欄位：`帳號`、`密碼`、「登入」、「清除」、「忘記密碼」、「尚未註冊」。
   - 使用 AJAX 兩段檢查：
     - 先查 [api/chk_acc.php](file:///d:/tempA/webdesign/2/api/chk_acc.php)：若為 0 → `alert("查無帳號")`並重置。
     - 再查 [api/chk_pw.php](file:///d:/tempA/webdesign/2/api/chk_pw.php)：若為 0 → `alert("密碼錯誤")`並重置；若正確則設定 `$_SESSION['user']`，`admin` 導向 `back.php`，一般會員導向 `index.php`（右上角顯示 `歡迎，test` 與 `登出` 按鈕）。
2. **忘記密碼（[2/front/forget.php](file:///d:/tempA/webdesign/2/front/forget.php) + [api/forget.php](file:///d:/tempA/webdesign/2/api/forget.php)）：**
   - 提示「請輸入信箱以查詢密碼」，查詢成功顯示 `您的密碼為:xxx`，查無顯示 `查無此資料`。
3. **會員註冊（[2/front/reg.php](file:///d:/tempA/webdesign/2/front/reg.php) + [api/reg.php](file:///d:/tempA/webdesign/2/api/reg.php)）：**
   - 檢查任一欄位空白 → `alert("不可空白")`
   - 檢查密碼與確認密碼不同 → `alert("密碼錯誤")`
   - 檢查帳號重複 → `alert("帳號重複")`
   - 全部通過寫入資料庫並跳 `alert("註冊完成，歡迎加入")`。

---

### Step 3：首頁頁籤與分類網誌 `（七）`
1. **首頁 4 頁籤（[2/front/main.php](file:///d:/tempA/webdesign/2/front/main.php)）：**
   - 顯示「健康新知」、「菸害防制」、「癌症防治」、「慢性病防治」（`02A02.txt`），點擊切換文章。
2. **分類網誌（[2/front/po.php](file:///d:/tempA/webdesign/2/front/po.php)）：**
   - 上方路徑導覽列須隨點選變動：`目前位置：首頁 > 分類網誌 > 慢性病防治`。
   - 左側選分類，透過 [api/get_list.php](file:///d:/tempA/webdesign/2/api/get_list.php) 載入該分類文章標題；點標題再透過 [api/get_news.php](file:///d:/tempA/webdesign/2/api/get_news.php) 顯示全文。

---

### Step 4：最新文章、人氣文章與按讚機制 `（十一）、（十二）`
1. **匯入文章：** 將 `02A03.txt ~ 02A06.txt` 文章匯入 `news` 資料表。
2. **最新文章區（[2/front/news.php](file:///d:/tempA/webdesign/2/front/news.php)）：**
   - 導覽列：`目前位置：首頁 > 最新文章區`。
   - 每頁 **5 筆**，`<` 前一頁、`>` 下一頁、現行頁碼放大。
   - **滑鼠點選標題**時，該列內容在摘要（`...`）與完整內容間切換展開。
   - **已登入會員**右側才顯示「讚」或「收回讚」，點擊呼叫 [api/good.php](file:///d:/tempA/webdesign/2/api/good.php) 同步更新 `log` 與 `news.good`。
3. **人氣文章區（[2/front/pop.php](file:///d:/tempA/webdesign/2/front/pop.php)）：**
   - 導覽列：`目前位置：首頁 > 人氣文章區`。
   - 依 `good DESC` 由大到小排序，每頁 **5 筆**。
   - 人氣欄顯示 `N個人說` + `02B03.jpg` 圖示；登入者可點「讚 / 收回讚」。
   - **滑鼠移至文章上時**，以浮動彈出視窗（`#alerr`）顯示完整文章內容。

---

### Step 5：問卷調查前台 `（十三）`
- 導覽列：`目前位置：首頁 > 問卷調查`（進入投票或結果頁須加上 `> 問卷題目`）。
- 列表欄位：`編號`、`問卷題目`、`投票總數`、`結果`、`狀態`。
- **權限區分：**
  - 未登入：狀態欄顯示「請先登入」，但可點「結果」看長條統計圖。
  - 已登入：狀態欄顯示「參與投票」，點擊顯示單選題選項與「我要投票」鈕。
- **投票與結果（[2/front/que.php](file:///d:/tempA/webdesign/2/front/que.php) + [api/vote.php](file:///d:/tempA/webdesign/2/api/vote.php)）：**
  - 送出投票後，該選項 `count+1` 且題目總票數 `count+1`，跳轉至結果頁。
  - 結果頁顯示長條圖、票數及百分比（例：`4票(40%)`）與「返回」按鈕。

---

### Step 6：後台管理界面 `（十四）～（十七）`
1. **後台架構（[2/back.php](file:///d:/tempA/webdesign/2/back.php)）：**
   - 左側選單 5 項：帳號管理、分類網誌、最新文章管理、講座管理、問卷管理；預設顯示 `請選擇管理項目`（[2/back/main.php](file:///d:/tempA/webdesign/2/back/main.php)）。
2. **帳號管理（[2/back/user.php](file:///d:/tempA/webdesign/2/back/user.php)）：**
   - 表格列出非 `admin` 帳號（密碼以 `*` 顯示）+「確定刪除」、「清空選取」按鈕。
   - 下方直接內嵌「新增會員」表單（與註冊同驗證規則）。
3. **最新文章管理（[2/back/news.php](file:///d:/tempA/webdesign/2/back/news.php)）：**
   - **注意：後台是每頁 3 筆分頁！**（前台是 5 筆）。
   - 含「顯示」與「刪除」核取方塊及「確定修改」按鈕（呼叫 [api/edit_news.php](file:///d:/tempA/webdesign/2/api/edit_news.php)）。
4. **問卷管理（[2/back/que.php](file:///d:/tempA/webdesign/2/back/que.php) + [api/add_que.php](file:///d:/tempA/webdesign/2/api/add_que.php)）：**
   - 「問卷名稱」、「選項」、點「更多」動態增加選項輸入框、「新增」、「清空」。

---

## 第三步：4 小時時間配置 & 驗收自我檢查

- **0:00–0:25**：建 5 張表、匯入 `02A03~02A08` 測資、完成 `base.php`
- **0:25–0:50**：完成 `index.php`、`back.php` 外框、瀏覽計數、跑馬燈、頁尾年份 + QR Code
- **0:50–1:40**：完成登入/登出、註冊、忘記密碼、後台帳號管理
- **1:40–2:35**：完成首頁 4 頁籤、`po.php` 分類網誌、`news.php` 展開、`pop.php` 彈窗與按讚
- **2:35–3:25**：完成問卷前後台（投票、百分比長條圖、後台動態選項）與後台 3 筆分頁文章管理
- **3:25–4:00**：全面測試錯別字/提示訊息字串，**並依 PDF 第 55 頁規定完成隨身碟備份！**

### 驗收檢查表（對照 PDF）
- [ ] 修改系統日期重整後，頁首日期變動且今日瀏覽重新從 1 計算
- [ ] `admin/1234` 進後台、`test/5678` 顯示 `歡迎，test` 與登出鈕
- [ ] 登入錯誤顯示 `查無帳號` / `密碼錯誤`；註冊錯誤顯示 `不可空白` / `密碼錯誤` / `帳號重複`
- [ ] 忘記密碼顯示 `您的密碼為:xxx` 或 `查無此資料`
- [ ] 最新文章前台 5 筆一頁（點擊展開全文）、後台 3 筆一頁；人氣文章依 `good` 降冪且滑鼠移入彈窗
- [ ] 頁尾版權西元年使用 `date("Y")` 動態顯示
