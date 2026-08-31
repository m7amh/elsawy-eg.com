-- ==========================================================
-- Add Gallery Images
-- Run this on your Hostinger database via phpMyAdmin
-- ==========================================================

USE `u947864929_AlSawy`;

-- Clear existing gallery data (optional - remove if you want to keep existing data)
TRUNCATE TABLE gallery;

-- Insert all 36 gallery images
INSERT INTO gallery (title, title_ar, image, category_id, description, is_active, sort_order) VALUES
('Al Sawy Waterproofing 1', 'الصاوي للعزل المائي 1', 'projectsgallery/al-sawy-waterproofing-egypt-1.jpg', 6, 'Waterproofing project in Egypt', 1, 1),
('Al Sawy Waterproofing 6', 'الصاوي للعزل المائي 6', 'projectsgallery/al-sawy-waterproofing-egypt-6.jpg', 6, 'Waterproofing work completed', 1, 2),
('Al Sawy Waterproofing 11', 'الصاوي للعزل المائي 11', 'projectsgallery/al-sawy-waterproofing-egypt-11.jpg', 6, 'Professional waterproofing service', 1, 3),
('Al Sawy Waterproofing 16', 'الصاوي للعزل المائي 16', 'projectsgallery/al-sawy-waterproofing-egypt-16.jpg', 6, 'High quality waterproofing', 1, 4),
('Al Sawy Waterproofing 21', 'الصاوي للعزل المائي 21', 'projectsgallery/al-sawy-waterproofing-egypt-21.jpg', 6, 'Waterproofing membrane installation', 1, 5),
('Al Sawy Waterproofing 26', 'الصاوي للعزل المائي 26', 'projectsgallery/al-sawy-waterproofing-egypt-26.jpg', 6, 'Complete waterproofing system', 1, 6),
('Al Sawy Waterproofing 31', 'الصاوي للعزل المائي 31', 'projectsgallery/al-sawy-waterproofing-egypt-31.jpg', 6, 'Waterproofing protection', 1, 7),
('Basement Waterproofing 3', 'عزل بدروم 3', 'projectsgallery/basement-waterproofing-mansoura-3.jpg', 6, 'Basement waterproofing in Mansoura', 1, 8),
('Basement Waterproofing 8', 'عزل بدروم 8', 'projectsgallery/basement-waterproofing-mansoura-8.jpg', 6, 'Basement moisture protection', 1, 9),
('Basement Waterproofing 13', 'عزل بدروم 13', 'projectsgallery/basement-waterproofing-mansoura-13.jpg', 6, 'Underground waterproofing', 1, 10),
('Basement Waterproofing 18', 'عزل بدروم 18', 'projectsgallery/basement-waterproofing-mansoura-18.jpg', 6, 'Foundation waterproofing', 1, 11),
('Basement Waterproofing 23', 'عزل بدروم 23', 'projectsgallery/basement-waterproofing-mansoura-23.jpg', 6, 'Basement water sealing', 1, 12),
('Basement Waterproofing 28', 'عزل بدروم 28', 'projectsgallery/basement-waterproofing-mansoura-28.jpg', 6, 'Complete basement protection', 1, 13),
('Basement Waterproofing 33', 'عزل بدروم 33', 'projectsgallery/basement-waterproofing-mansoura-33.jpg', 6, 'Basement insulation work', 1, 14),
('Basement Waterproofing 88', 'عزل بدروم 88', 'projectsgallery/basement-waterproofing-mansoura-88.jpg', 6, 'Advanced basement waterproofing', 1, 15),
('Bitumen Roll Roofing 5', 'عزل شفاف للحوائط 5', 'projectsgallery/bitumen-roll-roofing-5.jpg', 7, 'Transparent wall waterproofing', 1, 16),
('Bitumen Roll Roofing 10', 'عزل شفاف للحوائط 10', 'projectsgallery/bitumen-roll-roofing-10.jpg', 7, 'Transparent coating application', 1, 17),
('Bitumen Roll Roofing 15', 'عزل شفاف للحوائط 15', 'projectsgallery/bitumen-roll-roofing-15.jpg', 7, 'Wall waterproofing coating', 1, 18),
('Bitumen Roll Roofing 20', 'عزل شفاف للحوائط 20', 'projectsgallery/bitumen-roll-roofing-20.jpg', 7, 'Transparent wall protection', 1, 19),
('Bitumen Roll Roofing 25', 'عزل شفاف للحوائط 25', 'projectsgallery/bitumen-roll-roofing-25.jpg', 7, 'Commercial wall insulation', 1, 20),
('Bitumen Roll Roofing 30', 'عزل شفاف للحوائط 30', 'projectsgallery/bitumen-roll-roofing-30.jpg', 7, 'Transparent wall system', 1, 21),
('Polyurethane Foam 4', 'عزل بالشبك فايبر جلاس 4', 'projectsgallery/polyurethane-foam-insulation-4.jpg', 7, 'Fiber glass mesh insulation', 1, 22),
('Polyurethane Foam 9', 'عزل بالشبك فايبر جلاس 9', 'projectsgallery/polyurethane-foam-insulation-9.jpg', 7, 'Mesh reinforcement application', 1, 23),
('Polyurethane Foam 14', 'عزل بالشبك فايبر جلاس 14', 'projectsgallery/polyurethane-foam-insulation-14.jpg', 7, 'Fiber glass mesh installation', 1, 24),
('Polyurethane Foam 19', 'عزل بالشبك فايبر جلاس 19', 'projectsgallery/polyurethane-foam-insulation-19.jpg', 7, 'Mesh wall insulation', 1, 25),
('Polyurethane Foam 24', 'عزل بالشبك فايبر جلاس 24', 'projectsgallery/polyurethane-foam-insulation-24.jpg', 7, 'Fiber glass mesh system', 1, 26),
('Polyurethane Foam 29', 'عزل بالشبك فايبر جلاس 29', 'projectsgallery/polyurethane-foam-insulation-29.jpg', 7, 'Mesh insulation coating', 1, 27),
('Polyurethane Foam 34', 'عزل بالشبك فايبر جلاس 34', 'projectsgallery/polyurethane-foam-insulation-34.jpg', 7, 'Professional mesh application', 1, 28),
('Roof Thermal Insulation 2', 'عزل حراري للسطح 2', 'projectsgallery/roof-thermal-insulation-2.jpg', 8, 'Roof thermal insulation system', 1, 29),
('Roof Thermal Insulation 7', 'عزل حراري للسطح 7', 'projectsgallery/roof-thermal-insulation-7.jpg', 8, 'Industrial roof insulation', 1, 30),
('Roof Thermal Insulation 12', 'عزل حراري للسطح 12', 'projectsgallery/roof-thermal-insulation-12.jpg', 8, 'Thermal roof protection', 1, 31),
('Roof Thermal Insulation 17', 'عزل حراري للسطح 17', 'projectsgallery/roof-thermal-insulation-17.jpg', 8, 'Heat reduction roofing', 1, 32),
('Roof Thermal Insulation 22', 'عزل حراري للسطح 22', 'projectsgallery/roof-thermal-insulation-22.jpg', 8, 'Roof insulation material', 1, 33),
('Roof Thermal Insulation 27', 'عزل حراري للسطح 27', 'projectsgallery/roof-thermal-insulation-27.jpg', 8, 'Complete roof thermal system', 1, 34),
('Roof Thermal Insulation 32', 'عزل حراري للسطح 32', 'projectsgallery/roof-thermal-insulation-32.jpg', 8, 'Advanced thermal roofing', 1, 35),
('Al Sawy Waterproofing 88', 'الصاوي للعزل المائي 88', 'projectsgallery/basement-waterproofing-mansoura-88.jpg', 6, 'Premium waterproofing service', 1, 36);

-- Note: 
-- category_id: 6 = Residential (سكني)
-- category_id: 7 = Commercial (تجاري)
-- category_id: 8 = Industrial (صناعي)
-- Total: 36 images added
