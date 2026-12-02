# 題組四：精品電子商務網站（17300-102204）— 逐步實作指南

- 對應專案程式：[4/](file:///d:/tempA/webdesign/4/)
- 參考 PDF 頁數：第 71–87 頁（測試時間 240 分鐘）
- 實作檔案索引：[base.php](file:///d:/tempA/webdesign/4/base.php) | [index.php](file:///d:/tempA/webdesign/4/index.php) | [back.php](file:///d:/tempA/webdesign/4/back.php) | [db_q4.sql](file:///d:/tempA/webdesign/4/db_q4.sql)

---

## 第一步：清點考場「素材」資料夾提供什麼

| 類別 | 檔案名稱 | 用途 |
| :--- | :--- | :--- |
| **文書檔** | `0401.txt`（商品分類）、`0402.txt`（最新消息）、`0403.txt ~ 0410.txt`（8 件商品說明） | 建立大小分類、跑馬燈/最新消息、8 項商品資料 |
| **圖形檔** | `0401.jpg`（購物流程）、`0402.jpg`（我要購買）、`0403.jpg ~ 0410.jpg`（8 項商品） | 流程圖、購買鈕、商品主圖 |
| **按鈕圖** | `0411.jpg`（繼續選購）、`0412.jpg`（結帳櫃台）、`0413.jpg`（按此註冊）、`0414.jpg`（登入）、`0415.jpg`（刪除）、`0416.jpg`（LOGO）、`0417.jpg`（後台標題） | 介面按鈕與標題圖片 |
| **版型檔** | `04P01.htm`（首頁版型）、`04P02.htm`（後台管理版型） | 切割為 `index.php` 與 `back.php` |
| **函式庫** | `jQuery 1.8.3`（含）以上 | 帳號檢測、分類選單連動、登入驗證 |

---

## 第二步：Step-by-Step 完成試題動作要求（對照 PDF 八、動作要求）

### Step 1：資料夾、版型與資料庫 `（一）、（二）`
1. **建立目錄與 6 張資料表（見 [4/db_q4.sql](file:///d:/tempA/webdesign/4/db_q4.sql)）：**
   - `admin` (`id, acc, pw, pr`) — `pr` 用 `serialize()` 存權限陣列 `[1,2,3,4,5]`；預設 `admin` / `1234`
   - `bottom` (`id, bottom`) — 頁尾版權文字
   - `member` (`id, name, acc, pw, addr, email, tel, regdate`) — 會員資料
   - `type` (`id, name, big_id`) — 大分類（`big_id=0`）與中分類（`big_id=大分類id`）
   - `goods` (`id, no, name, price, stock, spec, intro, img, big, mid, sh`) — 8 件商品
   - `ord` (`id, no, acc, name, email, addr, tel, total, cart, orddate`) — `cart` 存 `serialize($_SESSION['cart'])`
2. **注意前後台 Session 分離：**
   - 會員用 `$_SESSION['mem']`，管理員用 `$_SESSION['admin']`，兩者分開才不會在測試時互相覆蓋！

---

### Step 2：前台標題區、商品分類側邊欄、最新消息、購物流程 `（三）、（四）、（六）`
1. **網站標題區（[4/index.php](file:///d:/tempA/webdesign/4/index.php)）：**
   - 選單：`回首頁`、`最新消息`、`購物流程`、`購物車`、`會員登入`（已登入變登出）、`管理登入`（已登入變返回管理）。
2. **動態商品分類側邊欄：**
   - 顯示 `全部商品(N)` 及各大分類 `名稱(N)`，滑鼠移入大分類展開其所屬中分類 `名稱(N)`（括號內為 `sh=1` 商品數量）。
3. **商品清單與詳細頁（[4/front/main.php](file:///d:/tempA/webdesign/4/front/main.php)、[4/front/detail.php](file:///d:/tempA/webdesign/4/front/detail.php)）：**
   - 頂部導覽文字：點全部顯示 `全部商品`；點大分類顯示 `大分類`；點中分類顯示 `大分類 > 中分類`。
   - **評分前資料：** 確保商品庫內有齊素材 `0403.txt~0410.txt` 的 **8 件商品**。
   - 每件商品顯示圖示、商品名稱、價錢、規格、簡介、「我要購買」（`0402.jpg`）。
   - 點商品圖片進入詳細頁：顯示分類、編號、價格、詳細說明、庫存量、購買數量、「我要購買」鈕、「返回」鈕。
4. **最新消息與購物流程（[4/front/news.php](file:///d:/tempA/webdesign/4/front/news.php)、[4/front/look.php](file:///d:/tempA/webdesign/4/front/look.php)）：**
   - 跑馬燈輪播 2 則最新消息標題（`0402.txt`）；點最新消息列表標題可查看詳細內容並返回。
   - 購物流程顯示 `0401.jpg`。

---

### Step 3：會員註冊、加法驗證碼登入、購物車與結帳 `（七）`
1. **會員註冊（[4/front/reg.php](file:///d:/tempA/webdesign/4/front/reg.php) + [api/chk_acc.php](file:///d:/tempA/webdesign/4/api/chk_acc.php)）：**
   - 欄位：姓名、帳號（旁有「檢測帳號」鈕）、密碼、電話、住址、電子信箱。
   - **強制規定：** **不得使用 `admin` 作為帳號註冊**，也不可與既有會員重複。
2. **數學驗證碼登入（[4/front/login.php](file:///d:/tempA/webdesign/4/front/login.php) + [api/chk_pw.php](file:///d:/tempA/webdesign/4/api/chk_pw.php)）：**
   - 系統亂數產生兩位數加法（例 `35 + 95 = `），答案存於 `$_SESSION['ans']`。
   - 驗證碼錯誤須跳出：`對不起，您輸入的驗證碼有誤請您重新登入`（見 PDF 圖 25）。
3. **購物車與結帳（[4/front/buycart.php](file:///d:/tempA/webdesign/4/front/buycart.php)、[4/front/checkout.php](file:///d:/tempA/webdesign/4/front/checkout.php) + [api/order.php](file:///d:/tempA/webdesign/4/api/order.php)）：**
   - 未登入點擊購買或購物車時，先導向登入/註冊頁（`?do=login`）。
   - 購物車以 `$_SESSION['cart'][$id] = $qt` 儲存，支援多筆商品、「刪除」單項、「繼續選購商品」、「進入結帳櫃檯」。
   - 結帳櫃檯帶出會員聯絡資訊與商品小計/總價，提供「確定送出」與「返回修改訂單」。
   - 送出後產生 **14 碼訂單編號**（前 8 碼 `yyyymmdd` + 後 6 碼流水/亂數），寫入 `ord` 資料表，跳出「訂購成功 感謝您的選購」，並清空 `$_SESSION['cart']`。

---

### Step 4：後台管理登入與權限設置 `（十）`
1. **管理登入（[4/front/admin.php](file:///d:/tempA/webdesign/4/front/admin.php)）：**
   - 預設 `admin` / `1234` + 兩位數加法驗證碼，登入後預設進「管理權限設置」。
2. **管理權限設置（[4/back/admin.php](file:///d:/tempA/webdesign/4/back/admin.php)、[add_admin.php](file:///d:/tempA/webdesign/4/back/add_admin.php)、[edit_admin.php](file:///d:/tempA/webdesign/4/back/edit_admin.php)）：**
   - `admin` 帳號固定顯示「此帳號為最高權限」，**不允許修改與刪除**。
   - 新增/修改管理員時，可勾選 5 項權限（1:商品分類與管理、2:訂單管理、3:會員管理、4:頁尾版權管理、5:最新消息管理）。
   - 在 [4/back.php](file:///d:/tempA/webdesign/4/back.php) 左側選單依登入管理員的 `pr` 陣列決定顯示哪些項目！

---

### Step 5：後台商品分類、商品管理、訂單、會員與頁尾 `（五）、（八）、（九）、（十一）`
1. **商品分類與管理（[4/back/th.php](file:///d:/tempA/webdesign/4/back/th.php)）：**
   - 上半部「商品分類」：新增大分類、選擇大分類新增中分類、修改/刪除分類（刪除大分類連帶清其中分類）。
   - 下半部「商品管理」：列表顯示編號、名稱、庫存量、狀態（販售中 / 已下架）、修改/刪除/上架/下架。
   - 新增/修改商品（[add_goods.php](file:///d:/tempA/webdesign/4/back/add_goods.php) / [edit_goods.php](file:///d:/tempA/webdesign/4/back/edit_goods.php)）：大分類與中分類必須連動（[api/get_types.php](file:///d:/tempA/webdesign/4/api/get_types.php)）；新增後自動分配 **6 碼商品編號**，修改時編號不可更改。
2. **訂單管理（[4/back/order.php](file:///d:/tempA/webdesign/4/back/order.php) / [order_detail.php](file:///d:/tempA/webdesign/4/back/order_detail.php)）：**
   - 點擊訂單編號進入明細頁，顯示買家聯絡資訊與商品清單、總價與「返回」鈕；支援刪除訂單。
3. **會員管理（[4/back/mem.php](file:///d:/tempA/webdesign/4/back/mem.php) / [edit_mem.php](file:///d:/tempA/webdesign/4/back/edit_mem.php)）：** 修改會員姓名/信箱/地址/電話，或刪除會員。
4. **頁尾版權管理（[4/back/bot.php](file:///d:/tempA/webdesign/4/back/bot.php)）：** 編輯/重置頁尾文字並同步更新前台。

---

## 第三步：4 小時時間配置 & 驗收自我檢查

- **0:00–0:30**：建 6 張表並先匯入 `0401.txt` 分類與 `0403~0410` 的 8 件商品（省去後面手動打 8 次表單），完成 `base.php`
- **0:30–1:05**：完成 `index.php` 側邊分類計數 + `main.php` + `detail.php` + `news.php` + `look.php`
- **1:05–1:55**：完成註冊（擋 `admin`）、加法驗證碼登入、`buycart.php`、`checkout.php`、`api/order.php`
- **1:55–2:50**：完成 `back.php` 權限控管 + `admin` 管理 + `th.php` 大/中分類與商品新增修改上下架（連動選單）
- **2:50–3:30**：完成 `order.php` / `order_detail.php`、`mem.php`、`bot.php`
- **3:30–4:00**：從註冊→買多件→結帳→不同權限管理員登入→查看訂單完整驗收，**依 PDF 第 86–87 頁規定備份至隨身碟！**

### 驗收檢查表（對照 PDF）
- [ ] 前台左側分類括號數量隨上下架即時變化，全部商品含 8 件資料
- [ ] 註冊嘗試輸入 `admin` 必須被拒絕；登入驗證碼錯誤必須跳錯誤訊息不可登入
- [ ] 購物車可連續加買多件、刪除單項、結帳後清空購物車並產生 14 碼訂單編號
- [ ] 後台新增受限權限的管理員後，用該帳號登入左側只看得到被授權的選單；`admin` 不可修改或刪除
- [ ] 新增與修改商品時，選擇大分類會連動更新中分類下拉選單，修改商品不可改商品編號
