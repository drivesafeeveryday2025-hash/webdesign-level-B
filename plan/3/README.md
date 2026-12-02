# 題組三：ABC 影城（17300-102203）— 逐步實作指南

- 對應專案程式：[3/](file:///d:/tempA/webdesign/3/)
- 參考 PDF 頁數：第 56–70 頁（測試時間 240 分鐘）
- 實作檔案索引：[base.php](file:///d:/tempA/webdesign/3/base.php) | [index.php](file:///d:/tempA/webdesign/3/index.php) | [back.php](file:///d:/tempA/webdesign/3/back.php) | [db_q3.sql](file:///d:/tempA/webdesign/3/db_q3.sql)

---

## 第一步：清點考場「素材」資料夾提供什麼

| 類別 | 檔案名稱 | 用途 |
| :--- | :--- | :--- |
| **圖形檔** | `03A01.jpg ~ 03A09.jpg`（預告片海報） | 首頁預告片介紹輪播 |
| **海報檔** | `03B01.png ~ 03B25.png`（院線片海報） | 院線片清單與簡介海報 |
| **分級圖** | `03C01.png ~ 03C04.png` | 普遍、輔導、保護、限制級圖示 |
| **訂票圖** | `03D01.png`（訂票人物）、`03D02.png`（空位）、`03D03.png`（已售座位）、`03D04.png`（電影院座位背景） | 線上劃位介面 |
| **影片檔** | `03B01v.avi ~ 03B25v.avi`（部分版本為 `.mp4`） | 院線片簡介頁面預告片播放（瀏覽器原生支援 `.mp4`，若給 `.avi` 需依場地環境使用 `<video>` / `<embed>`） |
| **版型檔** | `03P01.htm`（首頁）、`03P02.htm`（院線片簡介）、`03P03.htm`（後台管理） | 套用為前後台基礎版型 |
| **函式庫** | `jQuery 1.8.3`（含）以上 | 輪播動畫與線上訂票 AJAX |

---

## 第二步：Step-by-Step 完成試題動作要求（對照 PDF 八、動作要求）

### Step 1：資料夾、版型與資料庫 `（一）～（三）`
1. **建立目錄與 3 張資料表（見 [3/db_q3.sql](file:///d:/tempA/webdesign/3/db_q3.sql)）：**
   - `poster` (`id, name, img, sh, rank, ani`) — `ani`：1 淡入淡出、2 縮放、3 滑入滑出
   - `movie` (`id, name, level, length, ondate, publish, director, trailer, poster, intro, rank, sh`)
   - `orders` (`id, no, movie, date, session, qt, seats`) — **`seats` 用 `serialize()` 存 0~19 座位陣列**
   - **重要提示：** 資料表勿直接取名 `order`（SQL 保留字），建議命名為 `orders` 或查詢加反引號！
2. **主選單連結與登入（[3/index.php](file:///d:/tempA/webdesign/3/index.php)、[3/back.php](file:///d:/tempA/webdesign/3/back.php)）：**
   - 主選單包含：`首頁`、`線上訂票`、`會員系統`、`管理系統`。
   - 管理員預設帳密：**`admin` / `1234`**。
   - 後台管理選單（圖 6）：`網站標題管理 | 動態文字管理 | 預告片海報管理 | 院線片管理 | 電影訂票管理`。

---

### Step 2：預告片海報管理與前台動畫輪播 `（四）、（五）`
1. **後台預告片管理（[3/back/poster.php](file:///d:/tempA/webdesign/3/back/poster.php)）：**
   - 上半部清單：顯示縮圖、修改片名、**「往上 / 往下」排序鈕**（呼叫 [api/sw.php](file:///d:/tempA/webdesign/3/api/sw.php) 交換兩筆的 `rank`）、顯示 checkbox、刪除 checkbox、轉場效果下拉選單（淡入、縮放、滑出）。
   - 下半部新增表單（[api/add_poster.php](file:///d:/tempA/webdesign/3/api/add_poster.php)）：上傳海報並設定 `rank = max('rank') + 1`。
2. **前台預告片導覽區（[3/front/main.php](file:///d:/tempA/webdesign/3/front/main.php)）：**
   - 自動輪播 `sh=1` 依 `rank` 排序之海報與片名，套用該海報設定的 `ani`（1~3）。
   - 下方「按鈕列」**最多同時顯示 4 個縮圖按鈕**，超過 4 個時點左右箭頭水平移動；點擊縮圖即時切換上方大海報。
   - **評分前要求：** 至少包含 **6 張**預告片海報圖檔。

---

### Step 3：院線片管理、清單分頁與簡介頁 `（六）、（七）`
1. **後台院線片管理（[3/back/movie.php](file:///d:/tempA/webdesign/3/back/movie.php)、[add_movie.php](file:///d:/tempA/webdesign/3/back/add_movie.php)、[edit_movie.php](file:///d:/tempA/webdesign/3/back/edit_movie.php)）：**
   - **必填欄位規則：**
     - 分級為下拉選單：普遍級(1)、保護級(2)、輔導級(3)、限制級(4)。
     - 上映日期分為 **年（西元）、月（1~12）、日（1~31）** 三個下拉選單。
     - 支援上傳預告影片與電影海報、顯示/隱藏切換（[api/show_movie.php](file:///d:/tempA/webdesign/3/api/show_movie.php)）、往上/往下調整 `rank`、修改、刪除。
2. **前台院線片清單（[3/front/main.php](file:///d:/tempA/webdesign/3/front/main.php)）：**
   - **3 天檔期過濾條件（核心必考！）：**
     `WHERE sh = '1' AND ondate BETWEEN (今天 - 2 天) AND 今天`（即上映日含當天共 3 天，超過自動下檔！）。
   - **版面與分頁：** 每頁 **4 部（2 列 × 2 欄：左上、右上、左下、右下）**，超過 4 部做分頁。
   - **評分前要求：** 至少列出 **6 部**上映中的電影！
   - 每部電影顯示：片名、海報、分級圖示+文字、上映日期、「劇情簡介」鈕、「線上訂票」鈕（點線上訂票需自動帶入並選中該部電影）。
3. **院線片簡介頁（[3/front/intro.php](file:///d:/tempA/webdesign/3/front/intro.php)）：**
   - 顯示片名、分級、片長、上映日期、發行商、導演、海報、劇情簡介、「立即訂票」與「院線片清單」鈕，並可播放預告影片。

---

### Step 4：前台線上訂票 3 步驟 `（八）` — 題組三最高分關鍵！
在 [3/front/order.php](file:///d:/tempA/webdesign/3/front/order.php) 透過 AJAX 串接 5 支 API：
1. **步驟 1 — 三層連動選單：**
   - **電影（[api/get_movies.php](file:///d:/tempA/webdesign/3/api/get_movies.php)）：** 只列檔期內電影（扣除已下檔），若有傳 `?id=` 預設選中。
   - **日期（[api/get_days.php](file:///d:/tempA/webdesign/3/api/get_days.php)）：** 列出該片從 `ondate` 起算 3 天內且 **`>= 今天`** 的日期。
   - **場次（[api/get_sessions.php](file:///d:/tempA/webdesign/3/api/get_sessions.php)）：** 5 場固定（`14:00~16:00` 到 `22:00~24:00`）。
     - **當日過時場次過濾：** 若選「今天」且現在時間已超過 `14:00`（例 17:00 訂票），只可顯示尚未開演的場次（`18:00~20:00` 之後）。
     - **剩餘座位計算：** 每廳 20 位，查詢 `orders` 該電影＋日期＋場次已訂張數總和，`剩餘座位 = 20 - 已訂張數`。
2. **步驟 2 — 挑選座位（[api/get_booking.php](file:///d:/tempA/webdesign/3/api/get_booking.php)）：**
   - 顯示 **4 列 × 5 欄共 20 個座位**。
   - 比對資料庫已訂座位陣列：未賣出顯示 `03D02.png` + checkbox；已賣出顯示 `03D03.png`（無 checkbox）。
   - 勾選時即時更新「您已經勾選 X 張票」，**超過 4 張禁止再勾**。
   - 點「上一步」取消勾選並回到步驟 1（保留原選電影/日期/場次）。
3. **步驟 3 — 完成訂購（[api/order.php](file:///d:/tempA/webdesign/3/api/order.php)）：**
   - 訂單編號：**前 8 碼為訂購日期 `YYYYMMDD`，後 4 碼為遞增流水號**（例 `202612010001`）。
   - 顯示電影名稱、日期、場次、排號座位與總張數，點「確認」回首頁。

---

### Step 5：後台訂票管理與快速刪除 `（九）`
在 [3/back/order.php](file:///d:/tempA/webdesign/3/back/order.php) + [api/fast_del.php](file:///d:/tempA/webdesign/3/api/fast_del.php)：
- 訂單依**訂單編號由大到小**排列，顯示訂單編號、電影名稱、日期、場次、數量、座位排號與「刪除」鈕。
- **快速刪除：** 可選「依日期」輸入日期或「依電影」下拉選電影，按下「快速刪除」需跳出 **`confirm()` 確認視窗**才刪除所有符合訂單。

---

## 第三步：4 小時時間配置 & 驗收自我檢查

- **0:00–0:25**：建 `poster`、`movie`、`orders` 表（先匯入 6 張海報＋6 部檔期內電影）、寫 `base.php`
- **0:25–1:15**：做完後台 `poster.php`、`movie.php`（含 `sw.php` 排序與上傳）
- **1:15–1:55**：做完前台 `main.php` 輪播動畫（3 種特效 + 按鈕列左右滑動）與院線片 4 筆分頁 + `intro.php`
- **1:55–3:05**：全力完成線上訂票 3 步驟（日期場次過濾、剩餘座位、20 格劃位限 4 張、訂單編號）
- **3:05–3:40**：做完後台訂票管理與快速刪除 confirm
- **3:40–4:00**：驗證跨日/過時場次邏輯與重複劃位鎖定，**依 PDF 第 70 頁規定備份至「工作崗位+姓名」隨身碟！**

### 驗收檢查表（對照 PDF）
- [ ] 預告片至少 6 張、縮圖列只顯示 4 張、左右箭頭可切換、有淡入/縮放/滑出動畫
- [ ] 院線片至少 6 部（2×2 分頁）、`ondate` 超過 3 天的電影會自動隱藏
- [ ] 當日訂票會自動隱藏已過場次（例把電腦時鐘調到 17:00，只剩 18:00/20:00/22:00 三場）
- [ ] 同場次重複訂票時，前一張訂單的座位會變成已售出不可選、剩餘座位正確減少
- [ ] 劃位最多限選 4 張、訂單編號為 12 碼（`YYYYMMDD` + 4 碼流水號）
- [ ] 後台訂單依編號大到小排列，快速刪除前有確認視窗
