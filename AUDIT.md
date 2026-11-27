# Q Circle: Full System Audit

Date: 2026-11-25 · Scope: the whole repository at commit `8fda396` · Method: read-only code review. No code was changed or executed.

---

## 0. Stop-ship findings (deal with these before anything else)

| # | Finding | Where |
|---|---------|-------|
| 0.1 | **A phishing kit is in the repo.** It is German-language and fakes a login → SMS/email OTP → billing → credit-card flow. It includes a bot blocker and an operator `control.php` panel. Visitor IP logs in `people/*.txt` show it ran on a live host. The production server was compromised by someone with write access. | `application/language/de/**` |
| 0.2 | **Production DB credentials are in git history** (`synergyhospitalc_qcuser1` / `synergyhospitalc_qcircle`). | commit `dc0ca92`: `config`, `application/config/database.php` |
| 0.3 | **A web DB admin tool was deployed publicly.** `assets/error_log` shows it was hit on the production host (`/home/unitechc/qcircle.narmadagroupofcompany.com/`). The repo copy is 0 bytes. | `assets/phpminiadmin.php` |
| 0.4 | **Unauthenticated SQL injection** in login and sign-up. | `Login.php` `check_auth` (username, password), `register` :81 (`s_mobile1`), :105 (`u_country`) |
| 0.5 | **Any registered user can become admin.** Three ways: (a) post `s_type=Admin` at sign-up; (b) `stakeholder/ajax_update` lets anyone change any user's `s_type`; (c) `stakeholder/get_details` and `personnel/get_details` show the **plaintext password** (`s_p_v`) of any user id, including admin id 1. | `Login.php:96-123`, `Stakeholder.php:184-212, :278`, `Personnel.php:124` |
| 0.6 | **Patient medical documents are committed and publicly served.** 140 files, 133 MB, no auth on download. | `assets/docs/` |

**Immediate actions:**
1. Treat the production host as compromised. Rotate the DB, cPanel and FTP credentials and the CI `encryption_key`.
2. Remove `application/language/de/` and `assets/phpminiadmin.php` from the server and the repo.
3. Purge credentials and `assets/docs` from git history (`git filter-repo`).
4. Check the host for other web shells.
5. Consider whether the patient-data exposure triggers a breach notification obligation.

---

## 1. Architecture

- **Stack:** CodeIgniter 3.1.11, PHP 7.4 on cPanel (`.htaccess` handler `ea-php74`), MySQL via `mysqli`, jQuery + Bootstrap 4 admin template ("Skote"), DataTables, SweetAlert, Select2. There is no Composer, no migrations, no tests, and no schema file in the repo.
- **Request path:** `index.php` → CI router (`config/routes.php`, 628 routes, `translate_uri_dashes=TRUE`, default controller `Login`) → controller → model (Query Builder plus a lot of raw `$this->db->query`) → `views/main_content.php`, which wraps `include/header.php` + `Masters/<page>.php` + `include/footer.php`. The footer loads `assets/js/custom/<extra_js>.js`.
- **Page pattern:** every module is the same CRUD template.
  - `index()` renders the page.
  - `ajax_list()` serves server-side DataTables JSON. The model's `_get_datatables_query()` uses `like()` and a fixed order-column map. The HTML for each cell is built in the controller.
  - `ajax_add`, `ajax_edit/{id}`, `ajax_update`, `ajax_delete/{id}`, `get_details` (returns an HTML fragment) and toggles (`status_active`, `*_yes/no`, `*_accept`). The toggles are usually raw SQL with the id from the URL.
- **Autoload:** libraries `database, session, form_validation, datatables, encryption`; helpers `security, url, file, define, form`; model `Common`, which holds about 45 `*_array()` dropdown sources.
- **Constants:** `helpers/define_helper.php` maps `TBL_*` to table names, and `DOC_PATH = assets/docs`.
- **Config posture:**
  - `ENVIRONMENT` defaults to `development`, so errors are displayed.
  - `db_debug` is TRUE.
  - `csrf_protection` is FALSE.
  - `cookie_httponly` and `cookie_secure` are FALSE.
  - `encryption_key` is `'Test@123'`.
  - Sessions are file-based in the system temp dir.
  - `permitted_uri_chars` blocks quotes in URL segments. This is the only thing stopping SQL injection through the URL-id queries.
- **Mail:** a PHPMailer wrapper (`libraries/Phpmailer_lib.php`). It is used only by `Login::forgot_password`, which references the undefined `TBL_USER_EMAIL_FORMAT_MASTER` and `TBL_EMAIL_SETUP_MASTER` and the unused `user_master` table. It is broken and unrouted.
- **Dead libraries:**
  - `libraries/Datatables.php` is autoloaded but never called. Its global search, if it were used, is injectable at :307.
  - `Encrypt1.php` and `MY_Encrypt.php` extend the CI2 `CI_Encrypt` and are not used.

## 2. Identity, roles and access control

- **One table for all people:** `stakeholder`. Every user is a row: Admin, Personnel, Employee, Doctor, Customer (patient), Supplier. `s_type` is free text. `s_code` is the login username, auto-numbered `0001…` at self-registration.
- **Passwords:** stored as unsalted `md5` in `s_password`, and also as **plaintext** in `s_p_v`.
- **Login:** `Login::check_auth` → session `{user_id, username, password(hash), u_type, validated}` → login and logout are written to `user_login_attempt`. The WHERE clause also has an operator-precedence bug: `... AND status='1' AND password_expired_str IS NULL OR password_expired_str >= now` lets the trailing `OR` branch match on its own.
- **Authorization:** every controller constructor checks only `validated`. Role separation exists only in the menu (`header.php:158`, which needs `user_id==1 && u_type=='Admin'`) and in a few models that scope lists for non-admins. **Every endpoint is callable by every logged-in user, and sign-up is open.**
- **Other gating:**
  - `status` toggles login (`Stakeholder::category_active/deactive`, which any user can call).
  - `publish` is a soft-delete flag and also filters dropdowns.
  - `s_business1` ("Business I") is a display flag only.
  - "Business II" is derived as `counselling.cg_rate > 89999`.

## 3. Business domains and workflows

There is one portal and one DB, with several business **verticals** (`vertical` → `products` → `sub_product`). Every revenue-generating action writes a row to **`income_master`**, which is the financial hub. It is keyed by `im_unique_id` and `im_vertical_short_code`.

### 3.1 Eye hospital (largest domain)

Almost all clinical data is stored as columns on **one wide row in `patient_appointment`**, keyed by `pa_id`.

```
Patient_Appointment.ajax_add  (patient = session user, slot from pa_time, doctor = stakeholder[s_type=Doctor]) ──► income PA
   └─ patient_in  (pa_in_time)  ← every downstream list requires this
        ├─ History        pa_h_* + patient_complain        (masters: History_Present/1/2/3, Systolic, Diastolic)
        ├─ Vision         pa_v_*                            (masters: Vision1/2)
        ├─ Refraction I   p_r1_*     → Refraction II p_r2_* (prescription print)
        ├─ IOP            intraocular_pressure
        ├─ Dilation       pa_dilation, pa_dilation1/2/3 timestamps
        ├─ Diagnosis I    pa_d1_*  (lists rows with p_r2_date) → copies drug into p_ph_*; upserts diagnosis_referral
        │    └─ Diagnosis II pa_d2_details → Diagnosis Referral pa_dr_d_r_id
        ├─ Diagnostic Test / Blood Test   diagnosis_test / blood_test + report upload ──► income DT / BT
        ├─ Counselling    counselling (package, consents, B-scan, cg_accept) ──► income CG
        │    └─ Surgery   counselling rows where cg_accept='Yes'; sy_* checklist
        ├─ Pharmacy       p_ph_*, p_ph_accept, delivery ──► income PY/HP
        └─ Optical Lens / Frame / Delivery  p_ol_*, p_of_*, p_od_* ──► income OL / OF
   └─ patient_out (pa_out_time)
```

- Scheduling uses `schedule_master` (OPD/Surgery schedule) and `emp_schedule_master` (shift master).
- The `*_Product` masters (OL/OF/PH/Q/H) write `sub_product`, but the clinical dropdowns read `products` by `v_id`, so those masters are disconnected from the flow.
- `Doctor` (`doctors` table) is also unused by the flow.

### 3.2 Agri / dairy orders

- **Create:** `Order_Master.ajax_add` → `agri_order` (product from `products` with v_id 15-18; price, GST and amount posted by the client) → income `OD`.
- **Status progression:** `o_p_accept` → feedback (`ajax_update`) → `Delivery_Master`: `o_p_delivered_accept` → `o_p_delivered`.
- **Quality checks are standalone:** Pulses and Milk quality (`pulses_quality`, `milk_quality`) have no link to the order, product or batch and gate nothing.
- **No stock is decremented anywhere.**
- **Catalog mismatch:** `Agri_Product_Master` maintains `sub_product` (AG), while orders read `products`.

### 3.3 Travel

- Five name-only masters (`travel_location/flight/drive/car/stay`) share one view.
- `Preference` books a `travel` row and writes income `TL`, but with `im_p_id` set to the **location id**, so it is misattributed.
- `Amount` (`space` table, labelled "Profit" in the menu) writes income `SE`.

### 3.4 HR

- **Leave** (`leave_master`): self-applied, with substitutes and warnings 1-3.
- **Task** (`task_master`): Pending/Complete, plus admin verify.
- **Schedule:** Schedule / Employee_Schedule.
- **Stubs:** `Check_in_Check_out`, `Order`, `Delivery`, `Refraction`, `Optical_1/2`, `Inventory_1/2`, `Income_Inventory` and `Expense_Inventory` are stubs that clone Leave_Master and display `leave_master` data or "---".

### 3.5 Finance

- **Credit:** `credit_master` holds deposits per vertical. `Credit_Stmt` is a running balance of credit − `income_master` debits.
- **Expenses:** `expense1` / `expense2`, with bill upload and a paid flag. Expense I feeds the **Inventory I** ledger (in = expense qty, out = income qty).
- **Income:** list and verify `income_master`.
- **Profit:** per date, Σ income − Σ exp1 − Σ exp2. It counts unverified and unpaid rows and is visible to everyone.
- **Personnel Earning I:** income × `p_price2`, credited to the Personnel whose `s_code == vertical.v_code`.
- **Personnel Earning II:** daily PA/CG income × `s_personnel_ratio`%.
- **System Verification:** manual reconciliation against summed credit.
- **Feedback:** average ratings per vertical.

## 4. Security defects (beyond §0)

**Critical / High**
- **SQL injection through POST** (exploitable; only URL-segment ids are shielded by `permitted_uri_chars`):
  - Stakeholder :123, :190, :226, :263
  - Personnel :109
  - Personnel_Earning_II :98
  - Vertical :58, :88
  - Feedback :234
  - Products :69, :123
  - Agri_Product_Master :65, :114
  - all 5 Travel_* masters :61, :101
  - Patient_Appointment :197
  - History :177
  - Diagnosis_I :109
  - Dignosis_Test :207, :278, :289
  - Blood_Test :200, :285, :296
  - Counselling :300
  - Pharmacy :181
  - Optical_Lens :144
  - Optical_Frame :130
  - every History_*/Vision1/2 master :55
  - Diagnosis_Type :61, :101
  - Doctor :61, :101
  - Q/H/OL/OF/PH_Product name checks
  - second-order: `dt_test`, `bt_test`, `cg_d_r_id`
- **IDOR everywhere.** Every `ajax_edit`, `ajax_update`, `ajax_delete`, `get_details` and toggle trusts a client-supplied id. Any user can:
  - read or alter any patient record;
  - delete any stakeholder, including the admin;
  - edit any profile via the hidden `um_id`;
  - set anyone's earnings ratio, or change `vertical.v_code`, which redirects earnings;
  - verify credit or income, mark expenses paid, or clear their own leave warnings.
- **Stored XSS.** Cells and `get_details` HTML are built from raw DB values (names from open registration, feedback text, notes). The JS injects them with `.html()`. There is no output escaping and no CSRF protection, so XSS → session riding is trivial. Cookies are not HttpOnly.
- **File references.** When no file is uploaded, the stored filename comes straight from POST, which enables attribute injection or pointing at another patient's file. The "Old" option attaches the latest *other* patient's file. `Amount` delete can unlink a file that another record shares.

**Medium**
- Prices, quantities, amounts and GST are trusted from the client and written straight to income.
- Development-mode error display combined with `db_debug` leaks SQL and paths.

## 5. Functional / data-integrity defects

- **`Diagnosis_Referral::ajax_delete` deletes the whole `patient_appointment` row** (model `$table = TBL_PA`).
- `Refraction_I::ajax_update` overwrites the final Refraction II prescription columns (`p_r2_*`).
- **Wrong income links:**
  - Many inserts link income to the "latest row" instead of `insert_id()` (Patient_Appointment, Order_Master, Amount, Preference), which is a race condition.
  - Diagnostic and Blood tests link to the *previous* test, off by one.
  - Blood_Test reads `dt_gst`, so its GST is blank.
- `Counselling_Model::delete_income_by_id` filters on the wrong columns, so income is never removed and revenue is overstated.
- **Patient appointment flow:**
  - Every action sets `pa_publish=0`, which hides the row, so only one action is possible and `patient_out` is unreachable.
  - The double-booking check never fires.
  - Counselling and Surgery identify the patient by `add_uid`, which is the staff member, not `pa_s_id`.
  - The Optical Delivery filter is inverted.
  - `Vision::ajax_add` inserts fake appointments.
  - `diagnostic_test` inserts an empty `dt_test`, which breaks the list with an SQL error.
- **Reports and filters:**
  - The Personnel Earning II date filter is missing parentheses, so it applies to CG only; rows accumulate; the ratio is uncapped.
  - Credit_Stmt and Inventory_I ignore dates unless a person or product is chosen.
  - Ledgers keyed by `date.time` drop same-second rows.
  - Inventory_I keeps one balance across all products.
  - `getFiltteredData` uses undefined `$data` in Order_Master and Personnel_Earning, and uses `or_where` everywhere in Personnel_Earning_II.
- **Order flow:** deleted orders still show in Delivery; Delivery steps can be skipped; `update_uid` overwrite loses the audit trail; "Daily" subscriptions are rendered as N rows but billed once.
- **Broken CRUD:**
  - Credit_Master edit/update writes `t_*` columns.
  - Travel and Agri `get_by_id` have no FROM clause, and the Travel update reads the wrong id field.
  - Schedule_Master update writes fields that add never sets.
  - The Agri duplicate check uses `CG` instead of `AG`.
  - Amount divides by zero.
  - `DateTime::createFromFormat()->format()` fatals on bad input.
- **190 routes point to methods that don't exist.** `vision`, `history` and `dilation` routes are defined twice. JS calls `status_active/deactive` while routes define `category_*`, so this only works through default routing on case-insensitive filesystems.

## 6. Code hygiene

- **Duplicate and stale files:**
  - `History - Copy.php` and `Profit - Copy.php` are controllers that redeclare their classes; `Credit_Master_Model - Copy.php` is a model that does the same.
  - `views/Masters/history - Copy.php`.
  - The lowercase "controllers" `intraocular-pressure.php`, `order-master.php`, `refraction-i.php` and `refraction-ii.php` are actually stale views.
  - `assets/js/custom/*.php` are stale controller copies (BASEPATH-guarded).
  - `controllers/Common.php` is a broken `CI_Model` with undefined constants.
- Heavy copy-paste (≈90 near-identical controllers), N+1 queries per DataTables row, and HTML built in controllers.
- About 30 unused template demo scripts in `assets/js/pages` (crypto, ecommerce, …).
- `assets/error_log` is committed. `php.ini` contains MySQL server directives that PHP ignores.
- There are no tests, no schema or migrations, and no seed data, so the DB structure can only be inferred from the code.

## 7. Recommended order of work

1. **Incident response** (§0): rotate secrets, clean the host, purge history, remove the kit, phpminiadmin and `assets/docs` from the repo, and move uploads outside the web root behind an authenticated download controller.
2. **Authentication:**
   - parameterize the login and register queries;
   - switch to `password_hash`/`password_verify`;
   - drop `s_p_v`;
   - whitelist `s_type` at sign-up (default Customer, inactive until approved).
3. **Authorization:** add a `MY_Controller` base with role checks per controller and method, plus ownership checks on record ids.
4. **Global hardening:** enable CSRF, set HttpOnly and Secure cookies, set `CI_ENV=production` with `db_debug` off, and use a real `encryption_key`.
5. **Remove all raw-SQL interpolation:** use the Query Builder or bindings, and escape output (`html_escape`) in cells and `get_details`.
6. **Recompute money server-side** from `products`, and use `insert_id()` for income links.
7. **Fix the data-loss bugs** in §5 (Diagnosis_Referral delete, Refraction_I overwrite, Counselling income delete).
8. **Delete dead and duplicate files and dead routes,** then consider extracting a shared CRUD base to collapse the copy-paste.
