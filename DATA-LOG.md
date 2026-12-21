# Local Database – Data Log

Aa file ma local database (`qcircle` @ `qcircle.test`) ma me je data **umeryo, badlyo ke kadhyo** che, eni nondh che.
Darek navo badlav aa file ma niche umerato jaish.

> Aa khali **local** database ni vaat che. Live database ma me kai karyu nathi.

---

## Saransh (atyar sudhi)

| Table | Shu thayu | Ketli entry | Haal ni sthiti |
|---|---|---|---|
| `stakeholder` | Navi column `s_business2` umeri (structure) | – | Che (badha 17 record = `No`) |
| `stakeholder` | Navi Designation (Producer, Lens, Fitter, Mail, Logistic) enum ma umeri (structure) | – | Che |
| `stakeholder` | Demo Supplier umeryo | 1 row (`s_id` 55) | **Che** (demo mate rakhyo) |
| `stakeholder` | Test Supplier umeryo, pachhi kadhi nakhyo | 1 row (`s_id` 56) | **Nathi** (delete karyo) |
| `stakeholder` | Test mate details badli, pachhi mul jevi kari | 0007, 0016, Business II switch | Mul jevu che |
| `counselling` | Test mate `cg_accept` badlyu, pachhi pachhu | 1 row (`cg_id` 2) | Mul jevu che |
| `credit_master` | Test credit umeryo, pachhi kadhyo | 1 row (`cm_id` 13) | **Nathi** (delete karyo) |
| `leave_master` | Test leave umeri, pachhi kadhi | 1 row (`l_id` 41) | **Nathi** (delete kari) |
| `user_login_attempt` | Login karta system pote entry kare che | 26 row (`ula_id` 2025–2045, 2053–2056, 2058) | **Che** |

---

## Vigat

### 1. `stakeholder` – navi column `s_business2` (26-11-2026)
- File: `sql/2026_11_26_stakeholder_business2.sql`
- `ALTER TABLE stakeholder ADD COLUMN s_business2 ENUM('Yes','No') NOT NULL DEFAULT 'No' AFTER s_business1`
- Haal badha 17 stakeholder ma `s_business2 = 'No'`.
- **Live par pan aa SQL chalavvi padshe.**

### 2. `stakeholder` – Demo Supplier (26-11-2026 15:22)
App na Sign-up thi banavyo (database ma seedhu nathi nakhyu).

| s_id | s_code | Naam | Designation | Contact | GST | City |
|---|---|---|---|---|---|---|
| 55 | 0016 | Demo Supplier | Supplier | 9000000101 | 24ABCDE1234F1Z5 | Rajkot (360004) |

- Demo mate rakhyo che. Na joie to kadhi shakay:
  `DELETE FROM stakeholder WHERE s_id = 55 AND s_code = '0016';`

### 3. `stakeholder` – Test Register Supplier (umeryo ane kadhyo)
- `s_id` 56, `s_code` 0017, "Test Register Supplier", Contact 9000000202.
- Sign-up page test karva banavyo hato, test pachhi **delete** kari nakhyo.
- Asar: have pachhi navo stakeholder `s_id` 57 thi sharu thashe (auto increment). `s_code` 0017 fari malshe.

### 4. `stakeholder` – test mate karela badlav (mul jevu karyu)
- 0007 (Lata Xyz): Name, Contact, Pin, Designation ane Password badli joya. Pachhi badhi details, `update_uid` ane `update_date` sahit, **pehla jevi kari**.
- 0016 (Demo Supplier): GST badli joyo, pachhi pachho `24ABCDE1234F1Z5` karyo.
- Business II switch: 0016 mate Yes karyu, pachhi pachhu `No`.
- Admin (1), 0006 (44), 0007 (45), 0016 (55): test pehla nu backup lidhu hatu, ane test pachhi backup sathe sarkhavyu. Badhu **ekdam sarkhu** che.

### 5. `counselling` – Business I test (mul jevu karyu)
- `cg_id` 2: `cg_accept` thodi vaar `No` karyu, Business I No thay che e jova. Pachhi pachhu `Yes` karyu.

### 6. `user_login_attempt` – login ni entry (26-11-2026)
Aa table ma system **darek login vakhte pote** ek entry kare che. Test login thi aa entry bani che:

| Login user | Entry | ula_id |
|---|---|---|
| Admin (s_id 1) | 9 | 2025–2028, 2030–2032, 2036, 2043 |
| 0006 Aishwarya Nair (s_id 44) | 5 | 2033, 2037, 2038, 2044, 2045 |
| 0007 Lata Xyz (s_id 45) | 3 | 2034, 2039, 2040 |
| 0016 Demo Supplier (s_id 55) | 4 | 2029, 2035, 2041, 2042 |

- Savar na Admin login (2025–2028, 10:44–12:44) ma thi ketlak tame browser ma jate karela login hoy shake che.
- Na joie to kadhi shakay:
  `DELETE FROM user_login_attempt WHERE ula_id BETWEEN 2025 AND 2045;`

---

## Have pachhi na badlav

_(Navo data umerish ke badlish tyare ahiya tarikh sathe nondh umerish.)_

### 26-11-2026 – Notification report test
- `user_login_attempt`: Admin login thi **1 row** (`ula_id` 2053, 22:33). Report tapasva mate.
- Biju koi data umeryu ke badlyu nathi. Report khali vanche che.
- _Nondh:_ `ula_id` 2046–2052 (16:46–21:45) tamara jate karela login che, mara nahi.

### 26-11-2026 – Q2 Credit / Q3 Credit Statement test
- `credit_master`: test credit **1 row umeryo ane kadhyo** (`cm_id` 13, 0001 na naame, Amount 555 → 666 → 777).
  - Edit, Credit switch (0006), Verify ane Delete na hakk tapasya. Pachhi Admin e delete karyo.
  - Test pehla backup lidhu hatu. Test pachhi `credit_master` backup sathe **ekdam sarkhu** che.
  - Asar: navo credit have `cm_id` 14 thi sharu thashe (auto increment).
- `user_login_attempt`: `ula_id` 2054–2056 (22:47–22:48, Admin ane 0006). Emathi 0006 nu login maru che. Baki 1–2 tamara hoi shake.

### 26-11-2026 – Q4 Leave / Average - Four Month test
- `leave_master`: test leave **1 row umeri ane kadhi** (`l_id` 41, 0007 na naame, 10-12-2026 → 12-12-2026).
  - Edit, Substitute (0014), Warning I (Admin) ane Delete na hakk tapasya. Pachhi 0007 e pote delete kari.
  - Test pehla backup lidhu hatu. Test pachhi `leave_master` backup sathe **ekdam sarkhu** che.
  - Asar: navi leave have `l_id` 42 thi sharu thashe (auto increment).
- `user_login_attempt`: `ula_id` 2058 (23:06, Admin) maru login. `ula_id` 2057 (23:03) tamaru hoi shake.

### 26-11-2026 – Navi Designation (aakhi Excel nu kaam)
- `stakeholder.s_type` (structure): enum ma **Producer, Lens, Fitter, Mail, Logistic** umerya.
  - File: `sql/2026_11_26_stakeholder_new_designations.sql`. **Live par pan chalavvi padshe.**
  - Juna 17 stakeholder ni Designation badlai nathi.

### 27-11-2026 – Notification na 22 navo report
- Report khali data vanche che, database ma kai umeryu ke badlyu nathi.
- `user_login_attempt`: `ula_id` 2060 (11:11, Admin) maru login, report jova. `ula_id` 2059 (10:56) tamaru hoi shake.
- Access control na 7 agent: e loko e khali "na padvu joie" vala call j chalavya, koi data lakhayo nathi.

### 27-11-2026 – Aakhi recheck (alag alag login)
- `user_login_attempt`: `ula_id` 2061–2073 (13 row). Browser ma Admin, 0003, 0006, 0007, 0008, 0016 na saacha login thi bani. Emathi ketlik tamari pan hoi shake.
- "Na karvu joie" vala 40 lakhvana call: badha rokaya. 17 table nu checksum test pehla ane pachhi **sarkhu**, etle koi data badlayo nathi.

### 27-11-2026 – Lock niyam test (Optical Delivery) – bhool thi 1 row badlai
- `patient_appointment` `pa_id` 46: ek test call (0005 / `s_id` 43, 12:08:49) "rokavo joie" evu dhaaryu hatu pan saacho save thai gayo.
  - Badlayu: `p_od_id` NULL → 43, `p_od_frame` NULL → Yes, `p_od_lens1` NULL → '', `p_od_mail1` NULL → No, `p_od_accept` NULL → Yes, `p_od_date` NULL → 2026-11-27 12:08:49. Baki column (Lens II, Fitting, Quality, Mail II, Logistic, Feedback, Delivery II) NULL j che.
  - **27-11-2026 e paachhu karyu** (badha 6 column fari NULL). Vaparyeli SQL:
    `UPDATE patient_appointment SET p_od_id=NULL, p_od_frame=NULL, p_od_lens1=NULL, p_od_mail1=NULL, p_od_accept=NULL, p_od_date=NULL WHERE pa_id=46;`

### 27-11-2026 – Lock niyam test (Blood Collection / Diagnostic Test) – bhool thi 2 row badlai, 2 row umerai
- Be test call (Admin, 12:12:00 ane 12:12:01) "Report upload rokavo joie" evu dhaaryu hatu, pan Admin ne Report no hakk nathi etle file kadhi nakhai ane baki save thai gayu.
- `blood_test` `bt_id` 9: `bt_accept` Yes → No; `add_date` / `date` / `time` → 2026-11-27 12:12:00 / 2026-11-27 / 12:12:00 (juni kimat khabar nathi). Product (27), Rate (1200), Report emna em.
- `diagnosis_test` `dt_id` 13: `dt_accept` Yes → No; `add_date` / `date` / `time` → 2026-11-27 12:12:01 / 2026-11-27 / 12:12:01 (juni kimat khabar nathi). Product (4), Rate (800), Report emna em.
- `income_master`: 2 navi row umerai: `im_id` 212 (BT, `im_unique_id` 9, 1200) ane `im_id` 213 (DT, `im_unique_id` 13, 800). Pehla aa be test ni income row j nahoti.
- **27-11-2026 e paachhu karyu** (binary log ni juni tarikh sathe, niche juo). Vaparyeli SQL:
  `UPDATE blood_test SET bt_accept='Yes' WHERE bt_id=9;`
  `UPDATE diagnosis_test SET dt_accept='Yes' WHERE dt_id=13;`
  `DELETE FROM income_master WHERE im_id IN (212,213);`
  (`add_date` / `date` / `time` ni juni kimat male nahi; backup hoy to tyathi muko.)
- Baki badha "rokavo joie" vala call (Patient Appointment, Refraction II, Diagnosis I, Diagnosis II, Diagnosis - Referral, Blood / Diagnostic Test) rokaya, koi data lakhayo nathi.

### 27-11-2026 – Lock test: bhool thi thayela badlav paachha karya
- `blood_test` `bt_id` 9 ane `diagnosis_test` `dt_id` 13: ek test e Accept "Yes" → "No" karyu hatu, ane tarikh 27-11 12:12 kari hati.
  - MySQL binary log mathi juni kimmat kadhi ne **paachhi muki**:
    - `bt_id` 9: Accept Yes, 2026-07-15 18:01:00.
    - `dt_id` 13: Accept Yes, 2026-07-15 17:52:43.
- `income_master`: test thi banela 2 navo row (`im_id` 212, 213) **kadhi nakhya**.
- `patient_appointment` `pa_id` 46: Optical Delivery na 6 column **paachha NULL** karya.
- Binary log thi aaj na badha lakhan sarkhavya: test na badha badlav paachha thai gaya che, ane bijo koi test data rahyo nathi.
- Lock ni chhelli tapas (24 call): badha rokaya. Table checksum test pehla ane pachhi **sarkhu**. `assets/docs` ma navi file nathi.

## 29-11-2026 - Lock / Access Control save tests (local only)
- Before: full dump of local `qcircle` (mysqldump) + CHECKSUM of all 54 tables.
- During the tests (local qcircle.test): 1 order added (agri_order + income_master), counselling 6 Date II / Product / Time changed,
  blood test 8 income row deleted and added again, travel / space feedback of 0001 set to 5 (to open Pharmacy for 0001).
- After: dump restored; CHECKSUM of all 54 tables identical to before. Live database not touched.

## 18-12-2026 - SOP workflow modules (Retail/Bulk Pack - Local/Export) - local only
- Navi SQL file: `sql/2026_12_18_workflow_modules.sql` - 5 navi table banave che: `wf_shipment`, `wf_task`, `wf_task_file`, `wf_log`, `wf_alert`. Local DB ma lagavi didhi che. **Live DB ma pan aa SQL chalavvi padse.** Juna koi table ma badlav nathi.
- Navi file upload folder: `application/wf_files/` (PDF). Live par pan banse (controller khud banave che).
- Test mate temporary badlav (badha paachha karya):
  - `stakeholder` s_id 1, 54, 46, 55: `s_password` ane `s_p_v` thodi vaar mate test password kari hati. Backup thi **juni kimat paachhi muki** (verify karyu, sarkhi che).
  - `stakeholder`: 2 test Personnel (s_id 59 WFT1 / 60 WFT2) umerya, test pachhi **kadhi nakhya**.
  - `wf_*` table ma test shipments (BE-0001, BE-0002, RL-0001, BL-0001, RE-0001), steps, log, alerts, PDF files banya; test pachhi badha **TRUNCATE** karya (table khali, id 1 thi). `application/wf_files/` ni test PDF delete.
  - `user_login_attempt`: test login ni 26 row umerai hati, badhi **kadhi nakhi**.
- Email: `application/config/workflow_steps.php` ma `wf_mail_enabled=FALSE`, `wf_mail_to` / `wf_mail_from` khali. Koi email moklayo nathi.
- 18-12-2026 (UI fix test): Admin s_id 1 password fari thodi vaar mate test kari, pachhi juni kimat restore karyu; `wf_*` table fari TRUNCATE; test login row kadhi nakhi.

## 19-12-2026 - Email Settings (local only)
- Koi navo SQL nathi. Setting `application/config/wf_mail.json` ma save thay che (page thi banse; `.git/info/exclude` ma nakhi che, live par local file upload na karvi).
- Test: local fake mail server (127.0.0.1:2525) thi single ane multiple email check karya; koi bahar no email moklayo nathi. Test `wf_mail.json` delete karyu.
- Temporary: Admin s_id 1 password test mate badli ne juni kimat restore kari; test shipment BL-0001 ane tena step/log/alert delete karya; test login row delete.
- Nondh (18-12-2026): UI fix test pachhi `wf_*` table TRUNCATE karti vakhte user e banavelu test shipment RL-0001 (Buyer "Test") pan delete thayu hatu.
- 19-12-2026 (design fix test): Admin s_id 1 password thodi vaar mate test kari, pachhi juni kimat restore karyu; test login row delete; wf data ma koi badlav nathi.
- 19-12-2026 (demo, local only): My Tasks samjavva demo shipment RL-0002 (ws_id 4, Buyer 'Demo Buyer (test entry)') banavyu; Step 1 ma demo-invoice.pdf upload kari Done karyu (Verified baki). Aa entry rakhi che. Admin s_id 1 password thodi vaar mate badli ne juni kimat restore kari; test login row 2154 delete.
- 19-12-2026 (image upload test, local only): RL-0002 Step 1 par receipt.png/receipt.jpg upload kari check karyu; te 2 file rows, 2 log rows, files ane test login row 2157 delete. Admin password restore.
