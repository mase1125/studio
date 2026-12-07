-- 套餐「適用學校」多選支援
-- 既有 packages.school_id 保留作相容用途，真正的適用範圍改由 package_schools 控制。
-- 未設定對應紀錄的套餐不會在前台出現，避免回到全校通用的舊行為。

CREATE TABLE IF NOT EXISTS package_schools (
    package_id INT(11) NOT NULL,
    school_id  INT(11) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (package_id, school_id),
    KEY idx_package_schools_school (school_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 以既有 school_id 回填，确保升级后前台行为不变。
INSERT INTO package_schools (package_id, school_id)
SELECT id, school_id
FROM packages
WHERE school_id IS NOT NULL AND school_id > 0
ON DUPLICATE KEY UPDATE school_id = VALUES(school_id);

ALTER TABLE packages
    MODIFY COLUMN school_id INT(11) DEFAULT NULL
    COMMENT 'Legacy primary school; applicability is stored in package_schools';
