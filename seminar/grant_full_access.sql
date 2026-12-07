-- ============================================================================
-- ให้สิทธิ์ smart.se และ program.se เข้าถึงได้ "ทุกอย่าง" ในฐานข้อมูล ums_tsp
-- ----------------------------------------------------------------------------
-- รันหลังจากสร้างบัญชีแล้ว (add_admin_users.sql) เช่น:
--     mysql -h 127.0.0.1 -u seminar -p ums_tsp < grant_full_access.sql
--
-- โมเดลสิทธิ์ของระบบนี้คือ "อนุญาตโดยปริยาย ยกเว้นที่สั่งห้าม":
--   * Gear portal แสดงระบบจากกลุ่มที่ user สังกัด (umusergroup)
--   * เมนูแสดงทุกเมนูของระบบ ยกเว้นเมนูที่มีแถวสั่งห้าม (gpX=0 / pmX=0)
--   * CRUD ค่าเริ่มต้น = 1 ถ้าไม่มีแถวจำกัด
-- บัญชีใหม่ยังไม่มีแถวสิทธิ์จำกัดใดๆ จึงได้ CRUD เต็มอยู่แล้ว
-- เหลือแค่ผูกเข้า "ทุกกลุ่ม" (umusergroup) เพื่อให้เห็นและเข้าทุกระบบ
--
-- สคริปต์นี้รันซ้ำได้ (idempotent): กลุ่มที่ผูกแล้วจะไม่ผูกซ้ำ
-- ============================================================================

-- smart.se -> ผูกเข้าทุกกลุ่มใน umgroup
INSERT INTO umusergroup (UgGpID, UgUsID)
SELECT g.GpID, u.UsID
FROM umgroup g
JOIN umuser u ON u.UsLogin = 'smart.se'
WHERE NOT EXISTS (
    SELECT 1 FROM umusergroup ug
    WHERE ug.UgUsID = u.UsID AND ug.UgGpID = g.GpID
);

-- program.se -> ผูกเข้าทุกกลุ่มใน umgroup
INSERT INTO umusergroup (UgGpID, UgUsID)
SELECT g.GpID, u.UsID
FROM umgroup g
JOIN umuser u ON u.UsLogin = 'program.se'
WHERE NOT EXISTS (
    SELECT 1 FROM umusergroup ug
    WHERE ug.UgUsID = u.UsID AND ug.UgGpID = g.GpID
);

-- ตรวจผล: จำนวนกลุ่มที่ผูกให้แต่ละบัญชี ควรเท่ากับจำนวนกลุ่มทั้งหมดใน umgroup
SELECT u.UsLogin, COUNT(*) AS group_count
FROM umusergroup ug
JOIN umuser u ON u.UsID = ug.UgUsID
WHERE u.UsLogin IN ('smart.se', 'program.se')
GROUP BY u.UsLogin;

SELECT COUNT(*) AS total_groups FROM umgroup;
