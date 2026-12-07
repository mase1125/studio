-- Album rules: one price, several photo-type slots that must all be filled.
ALTER TABLE `package_items`
  MODIFY `kind` enum('included','addon','album') NOT NULL;

CREATE TABLE IF NOT EXISTS `package_album_slots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_item_id` int(11) NOT NULL,
  `photo_type_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `name_en` varchar(150) DEFAULT NULL,
  `limit_count` int(11) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `package_item_id` (`package_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `package_album_slot_specs` (
  `slot_id` int(11) NOT NULL,
  `spec_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`slot_id`, `spec_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
