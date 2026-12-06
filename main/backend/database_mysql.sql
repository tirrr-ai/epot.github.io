DROP TABLE IF EXISTS `epot`;

CREATE TABLE `epot` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `paslon` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `epot` (`username`, `password`, `paslon`) VALUES
('dummy1', 'TES101', 0),
('dummy2', 'TES102', 0),
('dummy3', 'TES103', 0),
('dummy4', 'TES104', 0),
('dummy5', 'TES105', 0),
('dummy6', 'TES106', 0),
('dummy7', 'TES107', 0),
('dummy8', 'TES108', 0),
('dummy9', 'TES109', 0),
('dummy10', 'TES110', 0),
('dummy11', 'TES111', 0),
('dummy12', 'TES112', 0),
('dummy13', 'TES113', 0),
('dummy14', 'TES114', 0),
('dummy15', 'TES115', 0),
('dummy16', 'TES116', 0),
('dummy17', 'TES117', 0),
('dummy18', 'TES118', 0),
('dummy19', 'TES119', 0),
('dummy20', 'TES120', 0),
('dummy21', 'TES121', 0),
('dummy22', 'TES122', 0),
('dummy23', 'TES123', 0),
('dummy24', 'TES124', 0),
('dummy25', 'TES125', 0),
('dummy26', 'TES126', 0),
('dummy27', 'TES127', 0),
('dummy28', 'TES128', 0),
('dummy29', 'TES129', 0),
('dummy30', 'TES130', 0);