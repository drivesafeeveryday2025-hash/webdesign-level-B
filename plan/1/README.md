# 題組一：卓越科技大學校園資訊系統（17300-102201）— 逐步實作指南

- 對應專案程式：[1/](file:///d:/tempA/webdesign/1/)
- 參考 PDF 頁數：第 21–38 頁（測試時間 240 分鐘）
- 實作檔案索引：[base.php](file:///d:/tempA/webdesign/1/base.php) | [index.php](file:///d:/tempA/webdesign/1/index.php) | [back.php](file:///d:/tempA/webdesign/1/back.php) | [db_q1.sql](file:///d:/tempA/webdesign/1/db_q1.sql)

---

## 第一步：清點考場「素材」資料夾提供什麼

| 類別 | 檔案名稱 | 用途 |
| :--- | :--- | :--- |
| **文書檔** | `01A01.txt`（最新消息）、`01A02.txt`（動態文字廣告） | 評分前匯入/新增至資料庫之測資 |
| **圖形檔** | `01B01.jpg ~ 01B04.jpg` | 網站標題橫幅圖片 |
| **動畫檔** | `01C01.gif ~ 01C06.gif` | 選單底圖 / 動畫圖片輪播 |
| **校園圖** | `01D01.jpg ~ 01D10.jpg` | 校園映像區圖片 |
| **小圖示** | `01E01.jpg ~ 01E02.jpg` | 校園映像上、下控制箭頭 |
| **版型檔** | `01P01.htm`（登入）、`01P02.htm`（首頁）、`01P03.htm`（後台）、`01P04.htm`（更多內容） | 直接改名與切割為 PHP 版面 |
| **函式庫** | `jQuery 1.8.3`（含）以上 | 前端互動效果使用 |

---

## 第二步：Step-by-Step 完成試題動作要求（對照 PDF 八、動作要求）

### Step 1：資料夾、版面與伺服器 `（一）`
1. **建立目錄與資料庫：**
   - 考場將網站放於 `D:\webXX`，在 phpMyAdmin 建立 `dbXX`（本機練習為 [1/](file:///d:/tempA/webdesign/1/) 與 `db01`）。
   - 版面規格：`1024 × 768 pixels`，上下左右各留 `10 pixels` 空白，水平置中（見 [1/css/css.css](file:///d:/tempA/webdesign/1/css/css.css) `#main`）。
2. **整理資料夾結構：**
   - 建立 `img/`、`icon/`、`css/`、`js/`、`front/`、`back/`、`modal/`、`api/`。
   - 把 `01P02.htm` 整理為 [index.php](file:///d:/tempA/webdesign/1/index.php)、`01P03.htm` 整理為 [back.php](file:///d:/tempA/webdesign/1/back.php)，把中間內容區塊抽換為 `include "./front/{$do}.php"` 與 `include "./back/{$do}.php"`。
3. **建立 9 張資料表（見 [1/db_q1.sql](file:///d:/tempA/webdesign/1/db_q1.sql)）：**
   - `title` (`id, img, text, sh`)
   - `ad` (`id, text, sh`)
   - `mvim` (`id, img, sh`)
   - `image` (`id, img, sh`)
   - `total` (`id, total`)
   - `bottom` (`id, bottom`)
   - `news` (`id, text, sh`)
   - `admin` (`id, acc, pw`) → 預設新增 `admin` / `1234`
   - `menu` (`id, text, href, sh, main_id`)
4. **撰寫 [1/base.php](file:///d:/tempA/webdesign/1/base.php)：** 建立 `DB` 類別、9 個資料表物件，並完成 `$_SESSION['view']` 判斷（只在第一次開啟網頁時將 `total` 加 1）。

---

### Step 2：管理登入與管理者帳號 `（十）、（十一）`
- **為什麼先做登入？** 因為前面標題、廣告、動畫、映像都要透過後台新增與測試！
1. **前台登入頁：** [1/front/login.php](file:///d:/tempA/webdesign/1/front/login.php)（帳號、密碼、「送出」、「清除」按鈕）。
2. **登入驗證 API：** [1/api/login.php](file:///d:/tempA/webdesign/1/api/login.php)
   - 驗證 `admin` 資料表；正確寫入 `$_SESSION['login']` 並跳轉 `back.php`（預設停在 `?do=title`）。
   - 錯誤跳出 `alert('帳號或密碼輸入錯誤')`，按確定返回 `?do=login`（[login.php](file:///d:/tempA/webdesign/1/front/login.php) 重新載入即清空帳號密碼）。
3. **登出與首頁按鈕切換：**
   - [1/index.php](file:///d:/tempA/webdesign/1/index.php) 右上方：未登入顯示「管理登入」，已登入顯示「返回管理」。
   - [1/back.php](file:///d:/tempA/webdesign/1/back.php) 右上方：「管理登出」呼叫 [1/api/logout.php](file:///d:/tempA/webdesign/1/api/logout.php) 清空 Session 並回到 `index.php`。
4. **管理者帳號管理：** [1/back/admin.php](file:///d:/tempA/webdesign/1/back/admin.php) + [1/modal/admin.php](file:///d:/tempA/webdesign/1/modal/admin.php)（新增時須含「確認密碼」欄位檢查）。

---

### Step 3：建立共用後台彈窗與統一 CRUD API
題組一 9 個後台頁面結構高度相似，寫好這 4 支共用 API 就能省下 60% 時間：
- [1/api/add.php](file:///d:/tempA/webdesign/1/api/add.php)：接收 `table` 名稱與上傳圖片（若有 `$_FILES['img']` 則存至 `../img/`），寫入資料庫。
- [1/api/edit.php](file:///d:/tempA/webdesign/1/api/edit.php)：一次處理整張表的修改文字、勾選/單選 `sh` 顯示狀態與 `del[]` 批次刪除。
- [1/api/upload.php](file:///d:/tempA/webdesign/1/api/upload.php) + [1/modal/upload.php](file:///d:/tempA/webdesign/1/modal/upload.php)：共用「更新圖片 / 更換動畫 / 更換圖片」彈窗。
- [1/api/edit_info.php](file:///d:/tempA/webdesign/1/api/edit_info.php)：處理單筆資料更新（`total` 與 `bottom`）。

---

### Step 4：後台 6 大視覺資料維護 `（三）～（八）`
1. **網站標題區 `（三）`：** [1/back/title.php](file:///d:/tempA/webdesign/1/back/title.php) + [1/modal/title.php](file:///d:/tempA/webdesign/1/modal/title.php)
   - **關鍵規定：** 縮圖尺寸 **`300×30` 像素（誤差 ±2 px）**；「顯示」為單選 `radio`（只能選 1 張）；前台 `<a title="替代文字">` 必須顯示替代文字。
   - **評分前資料：** 利用 `01B01.jpg` 等新增完成 **4 筆**資料。
2. **動態文字廣告區 `（四）`：** [1/back/ad.php](file:///d:/tempA/webdesign/1/back/ad.php) + [1/modal/ad.php](file:///d:/tempA/webdesign/1/modal/ad.php)
   - 「顯示」為多選 `checkbox[]`；前台 `<marquee>` 串接所有 `sh=1` 的文字。
   - **評分前資料：** 利用 `01A02.txt` 新增完成 **4 筆**資料。
3. **動畫圖片輪播區 `（五）`：** [1/back/mvim.php](file:///d:/tempA/webdesign/1/back/mvim.php) + [1/modal/mvim.php](file:///d:/tempA/webdesign/1/modal/mvim.php)
   - 前台 [1/front/main.php](file:///d:/tempA/webdesign/1/front/main.php) 使用 `setInterval(ww, 3000)` 輪播所有 `sh=1` 圖片。
   - **評分前資料：** 新增完成 **4 筆**動畫圖片資料。
4. **校園映像區 `（六）`：** [1/back/image.php](file:///d:/tempA/webdesign/1/back/image.php) + [1/modal/image.php](file:///d:/tempA/webdesign/1/modal/image.php)
   - **關鍵尺寸：** **前台 `150×103` 像素**、**後台 `100×68` 像素**（誤差 ±2 px）。
   - **後台分頁：** 超過 3 張分頁（每頁 3 筆），`<` 前一頁、`>` 下一頁、現行頁碼放大顯示。
   - **前台捲動：** 一次顯示 3 張，點擊 `01E01.jpg`（▲）與 `01E02.jpg`（▼）呼叫 `pp(1)` / `pp(2)` 移動。
   - **評分前資料：** 利用 `01D01.jpg~01D10.jpg` 新增完成 **4 筆**（建議 6 筆以驗證分頁與上下捲動）。
5. **進站總人數 `（七）`：** [1/back/total.php](file:///d:/tempA/webdesign/1/back/total.php) — 修改 `total` 數值；重新整理不累加，重開瀏覽器才累加。
6. **頁尾版權 `（八）`：** [1/back/bottom.php](file:///d:/tempA/webdesign/1/back/bottom.php) — 修改 `bottom` 文字並同步顯示於前後台頁尾。

---

### Step 5：最新消息區 `（九）` 與選單管理 `（十二）`
1. **最新消息 `（九）`：** [1/back/news.php](file:///d:/tempA/webdesign/1/back/news.php) + [1/front/main.php](file:///d:/tempA/webdesign/1/front/main.php) + [1/front/news.php](file:///d:/tempA/webdesign/1/front/news.php)
   - 前台首頁只顯示 **5 則**；若超過 5 則，標題列靠右顯示 **`More...`** 超連結。
   - 滑鼠移到消息項目上時，以彈出方塊（`#altt`）顯示完整詳細內容。
   - 點選 `More...` 進入 `front/news.php`（每頁 **5 筆**分頁，`< 1 2 >`，現行頁碼放大，同樣具備滑鼠移入彈出全文）。
   - **評分前資料：** 利用 `01A01.txt` 新增**至少 6 筆**最新消息。
2. **選單管理 `（十二）`：** [1/back/menu.php](file:///d:/tempA/webdesign/1/back/menu.php) + [1/modal/menu.php](file:///d:/tempA/webdesign/1/modal/menu.php) + [1/modal/submenu.php](file:///d:/tempA/webdesign/1/modal/submenu.php) + [1/api/submenu.php](file:///d:/tempA/webdesign/1/api/submenu.php)
   - 後台可新增/修改/刪除主選單（`main_id=0`），點「編輯次選單」可修改/刪除既有次選單，並可點「更多次選單」動態新增列。
   - 刪除主選單時，連同 `main_id` 等於該主選單的次選單一併刪除。
   - **評分前資料（必建！）：**
     1. 主選單 **`管理登入`**（連結至管理區登入頁面 `?do=login`）
     2. 主選單 **`網站首頁`**（連結至 `index.php`），並在底下建次選單 **`更多內容`**（連結至 `?do=news`）

---

## 第三步：4 小時時間配置 & 驗收自我檢查

- **0:00–0:25**：建 `webXX`、`dbXX`、9 張資料表、整理圖片/CSS/JS、寫 `base.php`
- **0:25–0:50**：切 `index.php`、`back.php`、登入/登出
- **0:50–2:15**：寫共用 `modal/` 與 `api/`，完成 9 個後台管理頁
- **2:15–3:20**：完成前台首頁輪播、跑馬燈、校園映像上下鈕、最新消息 More & Hover 彈窗、主/次選單展開
- **3:20–3:50**：依 `01A01.txt` / `01A02.txt` 補齊所有評分前規定筆數與兩個規定選單
- **3:50–4:00**：**依 PDF 第 38 頁規定備份至「工作崗位+姓名」隨身碟資料夾！**

### 驗收檢查表（對照 PDF）
- [ ] `title` 4 筆、縮圖 `300×30`、單選切換顯示、替代文字有浮現
- [ ] `ad` 4 筆跑馬燈正常滾動
- [ ] `mvim` 4 筆自動輪播
- [ ] `image` 前台 `150×103`（一次 3 張、▲▼正常捲動）、後台 `100×68`（3 筆一頁分頁）
- [ ] `total` 重新整理不加、關閉瀏覽器重開會加 1
- [ ] `news` 至少 6 筆、首頁 5 筆 + `More...`、滑鼠移入有詳細內容視窗、`More...` 頁面每頁 5 筆
- [ ] `menu` 有「管理登入」、「網站首頁」（含次選單「更多內容」）
- [ ] 登入帳密為 `admin` / `1234`，錯時跳 `帳號或密碼輸入錯誤`
