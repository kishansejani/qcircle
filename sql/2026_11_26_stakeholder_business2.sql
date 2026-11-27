-- Q1 - Stakeholder: Business II is now set by the Administrator (stored), not calculated.
-- Run once on each database (local, live).

ALTER TABLE `stakeholder`
  ADD COLUMN `s_business2` ENUM('Yes','No') NOT NULL DEFAULT 'No' AFTER `s_business1`;

-- Keep today's values: the old screen showed "Yes" when the stakeholder's first
-- counselling row had a rate above 89,999.
UPDATE `stakeholder` s
SET s.`s_business2` = 'Yes'
WHERE (SELECT c.`cg_rate` FROM `counselling` c WHERE c.`add_uid` = s.`s_id` LIMIT 1) > 89999;
