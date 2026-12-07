-- ============================================================================
-- เพิ่มบัญชีผู้ดูแลระบบสูงสุด (UsAdmin = 1) 2 บัญชี ลงฐานข้อมูล ums_tsp
-- ----------------------------------------------------------------------------
-- รันกับฐานข้อมูล ums_tsp เช่น:
--     mysql -h 127.0.0.1 -u seminar -p ums_tsp < add_admin_users.sql
--
-- "role สูงสุด" ในระบบนี้คือ flag UsAdmin = 1 (ตัวที่ Gear::checklogin ใส่ลง
-- session และใช้เปิดสิทธิ์ผู้ดูแลทั้งหมด) + UsActive = 1 (เปิดใช้งาน)
-- หมายเหตุ: UsActive, UsAdmin เป็น integer (1 = ใช่, 0 = ไม่)
--
-- รหัสผ่านเก็บเป็น md5("O]O" + รหัสผ่าน + "O[O") ตามที่โค้ด login ใช้
--     ('O]O' + '1234567890' + 'O[O')  ->  0865d135a0297bb1cea62b1a6ede0afd
--   ทั้งสองบัญชีใช้รหัสผ่าน 1234567890 เหมือนกัน ค่า hash จึงเท่ากัน
--
-- คอลัมน์ UsPwdExpDt / UsUpdDt เป็น datetime และทั้งตารางเก็บเป็น
-- '0000-00-00 00:00:00' (ตาม record จริง) ซึ่ง MySQL โหมด strict จะไม่ยอมเขียน
-- จึงสั่ง SET SESSION sql_mode='' ให้เหมือน runtime ของแอปก่อน insert
-- ค่า UsWgID / UsQsID / UsDpID = 1 อิงจากบัญชี admin ที่ใช้งานได้จริง (กัน FK)
--
-- สคริปต์นี้รันซ้ำได้ (idempotent): ถ้า UsLogin มีอยู่แล้วจะไม่เพิ่มซ้ำ
-- ============================================================================

SET SESSION sql_mode = '';

-- บัญชีที่ 1 : smart.se
INSERT INTO umuser
    (UsName, UsLogin, UsPassword, UsPsCode, UsWgID, UsQsID, UsAnswer, UsEmail,
     UsActive, UsAdmin, UsDesc, UsPwdExpDt, UsUpdDt, UsUpdUsID, UsSessionID, UsDpID)
SELECT
    'smart.se', 'smart.se', '0865d135a0297bb1cea62b1a6ede0afd', 'smart.se',
    1, 1, '', '', 1, 1, 'system administrator (added by script)',
    '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 0, 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM umuser WHERE UsLogin = 'smart.se');

-- บัญชีที่ 2 : program.se
INSERT INTO umuser
    (UsName, UsLogin, UsPassword, UsPsCode, UsWgID, UsQsID, UsAnswer, UsEmail,
     UsActive, UsAdmin, UsDesc, UsPwdExpDt, UsUpdDt, UsUpdUsID, UsSessionID, UsDpID)
SELECT
    'program.se', 'program.se', '0865d135a0297bb1cea62b1a6ede0afd', 'program.se',
    1, 1, '', '', 1, 1, 'system administrator (added by script)',
    '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 0, 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM umuser WHERE UsLogin = 'program.se');

-- ตรวจผล: ต้องเห็น 2 แถว UsActive = 1, UsAdmin = 1
SELECT UsID, UsLogin, UsName, UsActive, UsAdmin
FROM umuser
WHERE UsLogin IN ('smart.se', 'program.se');
