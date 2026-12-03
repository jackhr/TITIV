-- database/seeds/0001_sample_data.sql — LOCAL DEVELOPMENT SAMPLE DATA ONLY. Never run in production.
-- Load after migrations on an empty local database:
--   mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql
-- Converted from the old includes/fake_villas.php. Hero images (img_slug_1..3) point at the first three
-- photos in each villa's folder so the home page shows real pictures locally.

INSERT INTO villas (id, name, slug, url_slug, description, policies, bedrooms, beds, baths, guests, address, address_link, booking_dot_com_link, air_bnb_link, img_slug_1, img_slug_2, img_slug_3) VALUES
    (1, 'Villa Ordnance', 'Villa_Ordnance', 'villa-ordnance', 'Sample description for Villa Ordnance.', 'Set in English Harbour Town, Villa Ordnance offers accommodation with private pool, free WiFi and free private parking for guests who drive.<br>The air-conditioned accommodation is 1.3 km from Pigeon Point Beach. Guests can make use of a garden.<br>The apartment is fitted with 4 bedrooms, 4 bathrooms, bed linen, towels, a flat-screen TV, a fully equipped kitchen, and a balcony with garden views.<br>Windward Bay Beach is 1.9 km from the apartment, while Galleon Beach is 2.2 km away. The nearest airport is V. C. Bird International Airport, 19 km from Villa Ordnance.<br>A 50% deposit is required at least one week after booking or the booking will be cancelled. The remaining 50% must be made a week before arrival or upon arrival before checking in at the villa.', 3, 5, 4, 8, 'Nelson''s Dockyard, St. Paul, Antigua & Barbuda', 'https://www.google.com/maps/place/Villa+Ordnance/@17.0122616,-61.7670372,18z/data=!4m9!3m8!1s0x8c12eb4233fdcaed:0xe647b8550fe6d978!5m2!4m1!1i2!8m2!3d17.0123163!4d-61.7656349!16s%2Fg%2F11t80h0r5x?entry=ttu', 'https://www.booking.com/hotel/ag/villa-ordnance.html', 'https://www.airbnb.com/rooms/plus/20392292', 'AIR02-TITI-VillaOrdnance-Air1-2609JMR63954', 'AIR05-TITI-VillaOrdnance-Air2-2609JMR64034', 'AIR08-TITI-VillaOrdnance-Air1-2609JMR63930');
INSERT INTO villas (id, name, slug, url_slug, description, policies, bedrooms, beds, baths, guests, address, address_link, booking_dot_com_link, air_bnb_link, img_slug_1, img_slug_2, img_slug_3) VALUES
    (2, 'Casa Chiesa', 'Casa_Chiesa', 'casa-chiesa', 'Sample description for Casa Chiesa.', 'Sample policy one.<br>Sample policy two.', 3, 3, 4, 6, 'Falmouth, St. Paul, Antigua & Barbuda', 'https://maps.app.goo.gl/4nyHkHmL2ZX6yygf8', 'https://www.booking.com/hotel/ag/casa-chiesa.html', 'https://www.airbnb.com/rooms/plus/20392292', 'aerial-1', 'aerial-2', 'bathroom-1');
INSERT INTO villas (id, name, slug, url_slug, description, policies, bedrooms, beds, baths, guests, address, address_link, booking_dot_com_link, air_bnb_link, img_slug_1, img_slug_2, img_slug_3) VALUES
    (3, 'Little Rock Cottage', 'Little_Rock_Cottage', 'little-rock-cottage', 'Sample description for Little Rock Cottage.', 'Sample policy one.<br>Sample policy two.', 3, 2, 1, 3, 'Picadilly, St. Paul, Antigua & Barbuda', 'https://www.google.com/maps/place/Little+Rock+Cottage/@17.0210881,-61.7631826,67m/data=!3m1!1e3!4m9!3m8!1s0x8c12eb1ac1758b55:0x72a3ec35a3ee6cc4!5m2!4m1!1i2!8m2!3d17.0210637!4d-61.7630725!16s%2Fg%2F11rn2bvd_8?entry=ttu', 'https://www.booking.com/hotel/ag/little-rock-cottage.html', 'https://www.airbnb.com/rooms/plus/20392292', 'aerial-1', 'aerial-2', 'bedroom-1');
INSERT INTO villas (id, name, slug, url_slug, description, policies, bedrooms, beds, baths, guests, address, address_link, booking_dot_com_link, air_bnb_link, img_slug_1, img_slug_2, img_slug_3) VALUES
    (4, 'Goat Hill Studio', 'Goat_Hill_Studio', 'goat-hill-studio', 'Sample description for Goat Hill Studio.', 'Sample policy one.<br>Sample policy two.', 3, 1, 1, 2, 'Picadilly, St. Paul, Antigua & Barbuda', 'https://www.google.com/maps/place/Goat+cottage/@17.0211067,-61.7631886,67m/data=!3m1!1e3!4m6!3m5!1s0x8c12eb7276e6c287:0xb30472c6205b78cc!8m2!3d17.0212166!4d-61.7631333!16s%2Fg%2F11swfs0knn?entry=ttu', 'https://www.booking.com/hotel/ag/goat-hill-studio.html', 'https://www.airbnb.com/rooms/plus/20392292', 'bedroom-1', 'bedroom-2', 'bedroom-3');
INSERT INTO villas (id, name, slug, url_slug, description, policies, bedrooms, beds, baths, guests, address, address_link, booking_dot_com_link, air_bnb_link, img_slug_1, img_slug_2, img_slug_3) VALUES
    (5, 'Goat Rock Studio', 'Goat_Rock_Studio', 'goat-rock-studio', 'Sample description for Goat Rock Studio.', 'Sample policy one.<br>Sample policy two.', 3, 1, 1, 2, 'Picadilly, St. Paul, Antigua & Barbuda', 'https://www.google.com/maps/place/Goat+cottage/@17.0210881,-61.7631826,67m/data=!3m1!1e3!4m6!3m5!1s0x8c12eb7276e6c287:0xb30472c6205b78cc!8m2!3d17.0212166!4d-61.7631333!16s%2Fg%2F11swfs0knn?entry=ttu', 'https://www.booking.com/hotel/ag/goat-rock-studio.html', 'https://www.airbnb.com/rooms/plus/20392292', 'bedroom-1', 'bedroom-2', 'bedroom-3');

INSERT INTO minimum_stays (villa_id, dates, cost, minimum, date_order) VALUES
    (1, '15th December - 22nd April', '900', '7 nights', 1),
    (1, '23rd April - 10th May', '1000', '7 nights', 2),
    (1, '11th May - 14th December', '750', '5 nights', 3);

INSERT INTO ammenity_types (id, name) VALUES
    (1, 'Bathroom'), (2, 'Kitchen and dining'), (3, 'Outdoor'), (4, 'Internet and office'), (5, 'Not Included');

INSERT INTO ammenities (id, name, type_id) VALUES
    (1, 'Hair dryer', 1), (2, 'Shampoo', 1), (3, 'Hot water', 1),
    (4, 'Refrigerator', 2), (5, 'Microwave', 2), (6, 'Coffee maker', 2),
    (7, 'Private pool', 3), (8, 'BBQ grill', 3), (9, 'Outdoor furniture', 3),
    (10, 'Wifi', 4), (11, 'Dedicated workspace', 4),
    (12, 'Washer', 5), (13, 'Dryer', 5);

INSERT INTO villas_ammenities (villa_id, ammenity_id) VALUES
    (1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8), (1, 9), (1, 10), (1, 12),
    (2, 1), (2, 3), (2, 4), (2, 10), (2, 13),
    (3, 3), (3, 4), (3, 10),
    (4, 3), (4, 10), (4, 11),
    (5, 3), (5, 10);
