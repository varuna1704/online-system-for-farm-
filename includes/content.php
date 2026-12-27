<?php
declare(strict_types=1);

// Everything the growing guides say. Edit text, months or photos here.
// 'sow' and 'harvest' are month numbers (1 = January).

const GROUPS = [
    'crop'      => ['page' => 'Crop.php', 'title' => 'Crops', 'intro' => 'Three field grains: one for the cool season, two for the rains.'],
    'vegetable' => ['page' => 'vegetable.php', 'title' => 'Vegetables', 'intro' => 'Six kitchen staples that between them keep a field busy all year.'],
    'fruit'     => ['page' => 'Fruit.php', 'title' => 'Fruits', 'intro' => 'Orchard and vineyard plants that take a few years to pay back, then bear for many more.'],
];

const PHOTOS = [
    'field'       => ['id' => 'photo-1662608405054-dafe4cc17089', 'by' => 'Jaspreet Singh', 'page' => 'https://unsplash.com/photos/a-large-grassy-field-with-a-tree-vJFgUEsTWpQ'],
    'wheat'       => ['id' => 'photo-1786241455839-d39081f9efd0', 'by' => 'B S', 'page' => 'https://unsplash.com/photos/golden-wheat-stalks-in-field-Q2Z6BnGn0ys'],
    'maize'       => ['id' => 'photo-1554402100-8d1d9f3dff80', 'by' => 'Katherine Volkovski', 'page' => 'https://unsplash.com/photos/green-corn-plant-Q_MJjEN14uk'],
    'millet'      => ['id' => 'photo-1639086407827-0dadcd5718c9', 'by' => 'Jan Dommerholt', 'page' => 'https://unsplash.com/photos/a-close-up-of-a-plant-with-lots-of-dirt-on-it-LoYMSkQdVuU'],
    'ladyfinger'  => ['id' => 'photo-1664289242854-e99d345cfa92', 'by' => 'Punyashree Venkatram', 'page' => 'https://unsplash.com/photos/a-close-up-of-green-beans-DyOg_QYC-iY'],
    'potato'      => ['id' => 'photo-1781113160021-6d63ad6d1fc7', 'by' => 'Iryna Mokhonko-Nosach', 'page' => 'https://unsplash.com/photos/freshly-harvested-potatoes-with-roots-and-soil-in-the-garden-g6ViyJSaIwg'],
    'cauliflower' => ['id' => 'photo-1675861595435-1e3d00f8f2f5', 'by' => 'Shyamli Kashyap', 'page' => 'https://unsplash.com/photos/a-head-of-broccoli-growing-in-a-garden-1g9kfYSnnus'],
    'tomato'      => ['id' => 'photo-1592841200221-a6898f307baa', 'by' => 'Shalev Cohen', 'page' => 'https://unsplash.com/photos/red-and-green-tomato-fruit-5Oi5sG6G0z8'],
    'spinach'     => ['id' => 'photo-1574316071802-0d684efa7bf5', 'by' => 'Shutter Sphere Collective', 'page' => 'https://unsplash.com/photos/fresh-green-spinach-leaves-6AAptb2kBak'],
    'brinjal'     => ['id' => 'photo-1602293675566-39734b95e6b6', 'by' => 'Jason Leung', 'page' => 'https://unsplash.com/photos/purple-round-fruit-on-green-leaves-liYPGpwKR5M'],
    'mango'       => ['id' => 'photo-1788371844806-6dbff0696caa', 'by' => 'Natasha Reddy', 'page' => 'https://unsplash.com/photos/green-mangoes-on-leafy-branch-1nkznEYH1Hg'],
    'guava'       => ['id' => 'photo-1758614027714-727d96a81551', 'by' => 'Duy Le Duc', 'page' => 'https://unsplash.com/photos/a-single-green-guava-hanging-from-a-branch-TPqm7Qa7zYM'],
    'grape'       => ['id' => 'photo-1596398267243-3e9b68ea5ad9', 'by' => 'Moritz Knöringer', 'page' => 'https://unsplash.com/photos/green-grapes-on-brown-tree-branch-during-daytime-3pyjQdnjfn8'],
];

const PLANTS = [
    'wheat' => [
        'name' => 'Wheat', 'hindi' => 'गेहूं', 'group' => 'crop', 'sow' => [10, 11, 12], 'harvest' => [3, 4],
        'sow_note' => 'Best from 15 October to the first week of November. Use a late variety after that.',
        'summary' => 'A cool-season grain and a staple across northern and north-western India.',
        'facts' => ['Soil' => 'Clay loam or loam that holds moderate water', 'Yield' => 'About 19 to 23 quintals per acre, by variety', 'Days to harvest' => '135 to 160'],
        'sections' => [
            'Climate' => ['Wheat likes a cool season with moderate rainfall. Finish main sowing within the first fortnight of November.'],
            'Land preparation' => ['Plough twice with an iron plough, then two or three times with a cultivator until the soil is fine.', 'Spread 12.5 tonnes of farmyard manure or compost per hectare on the unploughed field.', 'Form beds of 10 or 20 square metres with good irrigation channels.'],
            'Seed treatment' => ['Treat seed with a fungicide such as carbendazim or thiram at 2 g per kg of seed, 24 hours before sowing.'],
            'Fertilizer' => ['Follow your soil test. Without one, a blanket dose is 80:40:40 kg of NPK per hectare.', 'Work in half the nitrogen and all the phosphorus and potash before sowing.'],
            'Water' => ['Irrigation matters most at the crown-root and flowering stages.'],
            'Varieties' => ['PBW 725: dwarf, about 23 quintals per acre in 155 days. Resists yellow and brown rust.', 'Unnat PBW 343: timely sown, about 23.2 quintals per acre in 155 days.', 'PBW 1 Zn: about 22.5 quintals per acre in 151 days.', 'PBW 677: about 22.4 quintals per acre in 160 days.', 'WH 542: about 20 quintals per acre in 135 to 145 days.', 'PBW 752: late variety for irrigated land, about 19.2 quintals per acre.'],
        ],
    ],
    'maize' => [
        'name' => 'Maize', 'hindi' => 'मक्का', 'group' => 'crop', 'sow' => [6, 7, 10, 11], 'harvest' => [3, 9, 10],
        'sow_note' => 'Mainly with the monsoon. A winter crop is possible with irrigation.',
        'summary' => 'Called the queen of cereals for its yield. It feeds people and animals, and supplies starch and oil.',
        'facts' => ['Soil' => 'Well-drained sandy loam with organic matter', 'Soil pH' => '5.5 to 8.0', 'Yield' => '40 to 50 quintals per hectare for high-yielding varieties, 15 to 20 for local ones'],
        'sections' => [
            'Climate' => ['Maize grows from temperate highlands to the tropics. It needs moderate warmth and steady moisture, and suffers when water stands in the field.'],
            'Land preparation' => ['Plough deeply four or five times to make a level bed.', 'Add 5 tonnes of farmyard manure or compost per acre. Keep manure out of the sun, which drives off nutrients.'],
            'Seed treatment' => ['Treat seed with a fungicide such as carbendazim or thiram at 2 g per kg, then dry it in shade before sowing.'],
            'Fertilizer' => ['Follow your soil test. A common dose is 40:30:20 kg of NPK per acre.', 'Give all the phosphorus and potash at sowing. Split the urea between sowing, knee height and tasselling.', 'Zinc sulphate at 10 kg per acre helps where zinc is low.'],
            'Water' => ['Keep moisture steady during tasselling, the most sensitive stage.'],
            'Weeds' => ['Weed early. Young maize loses nutrients quickly to competition.'],
        ],
    ],
    'millet' => [
        'name' => 'Pearl millet', 'hindi' => 'बाजरा', 'group' => 'crop', 'sow' => [6, 7], 'harvest' => [9, 10],
        'sow_note' => 'With the first good monsoon rain.',
        'summary' => 'A hardy dryland grain that also gives good fodder. It crops where wheat and maize would fail.',
        'facts' => ['Soil' => 'Black cotton or sandy loam with good drainage', 'Temperature' => '20 to 30 °C', 'Rainfall' => '40 to 60 cm a year', 'Yield' => '12 to 17 quintals per acre irrigated, 6 to 8 rainfed'],
        'sections' => [
            'Climate' => ['Bajra stands up to drought and warm, dry weather. Moist weather helps while it is putting on leaf.', 'It is a monsoon crop in the north. Some southern areas grow it in summer with irrigation.'],
            'Soil' => ['It accepts a wide range of soils, including salty ones, but not waterlogged or strongly acidic land.'],
            'Land preparation' => ['Harrow two or three times after ploughing, until the soil is fine. Clear weeds so seed goes in at an even depth.'],
            'Varieties' => ['Most land is sown with hybrids. Open-pollinated varieties suit drought-prone areas better.'],
            'Fertilizer and water' => ['A moderate dose of fertilizer and light watering are enough. The crop matures quickly.'],
        ],
    ],
    'ladyfinger' => [
        'name' => 'Ladyfinger', 'hindi' => 'भिंडी', 'group' => 'vegetable', 'sow' => [2, 3, 6, 7], 'harvest' => [4, 5, 8, 9, 10],
        'sow_note' => 'Once for summer, and again with the rains.',
        'summary' => 'Okra, or bhindi, is a warm-season crop picked every few days once it starts bearing.',
        'facts' => ['Soil' => 'Well-drained loam', 'Soil pH' => '5.5 to 7.5', 'Temperature' => '24 to 27 °C', 'Yield' => '7 to 10 tonnes per acre'],
        'sections' => [
            'Climate' => ['Okra needs a long, warm season and is badly hurt by frost. Seed will not sprout below about 20 °C.'],
            'Land preparation' => ['Plough two or three times. Mix in 10 to 12.5 tonnes of farmyard manure per acre and 150 kg of neem cake.'],
            'Water' => ['Irrigate every five to seven days, depending on soil and weather.'],
            'Fertilizer' => ['Follow your soil test. Top-dress with half the nitrogen four weeks after sowing, then earth up the plants.'],
            'Intercropping' => ['Soybean and bhindi grow well together in alternate rows.'],
            'Varieties' => ['Arka Anamika: 130 to 135 days. Tolerates yellow vein mosaic and cooks well.', 'Arka Abhay: 120 to 130 days, stores well.', 'Parbhani Kranti: dark green fruit 10 to 15 cm long, fairly tolerant to yellow vein mosaic.', 'Pusa Sawani: dark green fruit.'],
        ],
    ],
    'potato' => [
        'name' => 'Potato', 'hindi' => 'आलू', 'group' => 'vegetable', 'sow' => [10, 11], 'harvest' => [1, 2, 3],
        'sow_note' => 'In the plains, as the weather cools.',
        'summary' => 'Grown in India for over 300 years: low-cost energy, with vitamin C, B1 and minerals.',
        'facts' => ['Soil' => 'Well-drained sandy or medium loam, rich in humus', 'Soil pH' => '5.0 to 6.5', 'Days to harvest' => '75 to 120', 'Yield' => '6 to 8 tonnes per acre'],
        'sections' => [
            'Soil' => ['Slightly acidic soil limits scab disease. Avoid alkaline or salty land.'],
            'Land preparation' => ['Plough 24 to 25 cm deep and let the sun reach the soil. Tubers need loose ground.', 'Mix in 10 to 12 tonnes of well-rotted farmyard manure per acre at the last ploughing.'],
            'Fertilizer' => ['Needs vary with soil, variety and rotation, so start from a soil test.', 'Biofertilizers such as Pseudomonas, Trichoderma and phosphate-solubilising bacteria can go in with the manure at 5 kg per acre.'],
            'Early blight' => ['Look for dark spots with rings on the lower leaves. It survives on old plant debris and also lives on tomato.', 'Rotate crops, clear debris after harvest and grow tolerant varieties such as Kufri Naveen, Kufri Sindhuri and Kufri Jeevan.', 'If it spreads, ask your local agriculture officer for a suitable spray.'],
            'Harvest' => ['The crop is ready when leaves yellow and tubers come away easily.'],
            'Varieties' => ['Kufri Jyoti, Kufri Muthu, Kufri Swarna, Kufri Thangam, Kufri Malar, Kufri Soga and Kufri Giriraj are commonly grown.'],
        ],
    ],
    'cauliflower' => [
        'name' => 'Cauliflower', 'hindi' => 'फूलगोभी', 'group' => 'vegetable', 'sow' => [6, 7, 8, 9, 10], 'harvest' => [1, 2, 10, 11, 12],
        'sow_note' => 'Early varieties first. Match the variety to the month.',
        'summary' => 'A cool-season crop where the variety must suit the sowing month.',
        'facts' => ['Soil' => 'Deep loam, high in organic matter', 'Soil pH' => '5.5 to 6.6', 'Spacing' => '45 × 30 cm early, 60 × 45 cm later', 'Yield' => '15 to 20 tonnes per hectare in the plains, 20 to 30 in the hills'],
        'sections' => [
            'Climate' => ['Young plants grow best around 23 °C. Curds form as the weather cools.'],
            'Seed rate' => ['Per hectare: 600 to 750 g for early varieties, 500 g for mid-early, 400 g for mid-late and 300 g for late.'],
            'Water' => ['Irrigate just after transplanting. In high-rainfall areas, plant on ridges.'],
            'Fertilizer' => ['The recommended dose is 200:125:125 kg of NPK per hectare. Adjust it to your soil test.'],
            'Care' => ['Fill gaps 20 days after planting. Hoe lightly on days 30 and 45, because the roots are shallow.'],
            'Blanching' => ['For pure white curds, draw the outer leaves over the head and tie them. Use a different twine colour each day to see which to cut first.'],
            'Varieties' => ['Early: Early Kunwari, Pusa Deepali, Pant Gobhi 2 and 3, Pusa Early Synthetic.', 'Mid-early: Improved Japanese, Pusa Hybrid 2, Pusa Sharad, Pant Gobhi 4.', 'Mid-late: Pusa Synthetic, Pant Shubhra, Pusa Shubhra, Pusa Himjyoti, Punjab Giant 35.', 'Late: Pusa Snowball 1, Pusa Snowball K-1.'],
        ],
    ],
    'tomato' => [
        'name' => 'Tomato', 'hindi' => 'टमाटर', 'group' => 'vegetable', 'sow' => [1, 2, 3, 7, 8, 9], 'harvest' => [4, 5, 6, 10, 11, 12],
        'sow_note' => 'Raise seedlings in a nursery, then transplant.',
        'summary' => 'Needs full sun, regular water and support for the stems.',
        'facts' => ['Light' => 'Full sun', 'Water' => 'Regular, especially at fruit set', 'Support' => 'Stake early'],
        'sections' => [
            'Growing' => ['Keep moisture regular so fruit sets well.', 'Staking improves air flow and makes picking easier.'],
            'Fertilizer' => ['Potash-rich feeding helps colour and firmness.'],
            'Disease' => ['Act early against blight in humid weather.'],
        ],
    ],
    'spinach' => [
        'name' => 'Spinach', 'hindi' => 'पालक', 'group' => 'vegetable', 'sow' => [1, 2, 9, 10, 11], 'harvest' => [1, 2, 3, 10, 11, 12],
        'sow_note' => 'Sow in batches for a steady supply.',
        'summary' => 'A quick, cool-season leaf crop that can be cut several times.',
        'facts' => ['Season' => 'Cool', 'Water' => 'Light and frequent', 'Harvest' => 'Several cuttings'],
        'sections' => [
            'Growing' => ['Frequent light irrigation keeps the leaves tender.', 'Cut at intervals and the plants keep supplying.'],
            'Fertilizer' => ['Nitrogen gives greener, heavier leaves.'],
        ],
    ],
    'brinjal' => [
        'name' => 'Brinjal', 'hindi' => 'बैंगन', 'group' => 'vegetable', 'sow' => [1, 2, 6, 7, 8], 'harvest' => [4, 5, 9, 10, 11],
        'sow_note' => 'Raise seedlings in a nursery, then transplant.',
        'summary' => 'A warm-season crop that keeps bearing when picked often.',
        'facts' => ['Climate' => 'Warm', 'Soil' => 'Fertile', 'Water' => 'Steady through flowering'],
        'sections' => [
            'Growing' => ['Steady moisture supports flowering and fruiting.', 'Pick regularly to raise the total yield.'],
            'Pests' => ['Keep the field clean to reduce shoot and fruit borer.'],
        ],
    ],
    'mango' => [
        'name' => 'Mango', 'hindi' => 'आम', 'group' => 'fruit', 'sow' => [6, 7, 8], 'harvest' => [4, 5, 6, 7],
        'sow_note' => 'Plant grafts as the rains begin. In very wet areas, wait until heavy rain has passed.',
        'summary' => 'India’s best-known fruit. It suits tropical and subtropical land, and pays in semi-arid areas with irrigation.',
        'facts' => ['Soil' => 'Well-drained red loam', 'Soil pH' => '6.5 to 8.0', 'Yield' => '8 to 10 tonnes per hectare up to year 15, then 15 to 20'],
        'sections' => [
            'Planting' => ['Use healthy, true-to-type grafts with a smooth union, from a source you trust.', 'Set the graft in the pit, firm the soil, water at once and tie it to a bamboo stake.'],
            'Training' => ['Remove lower branches up to half a metre from the ground. Keep four or five well-spaced branches as the main limbs.'],
            'Fertilizer' => ['First year, per tree: 10 kg farmyard manure, 100 g nitrogen, 50 g phosphorus and 100 g potash. Increase it each year.', 'At ten years, per tree: farmyard manure with 1 kg nitrogen, 500 g phosphorus and 1 kg potash.'],
            'Varieties' => ['North: Dashehari, Langra, Chausa, Bombay Green.', 'East: Fazli, Krishna Bhog, Himsagar, Gulab Khas, Jardalu.', 'West: Alphonso, Kesar, Pairi, Mankurad, Fernandin.', 'South: Totapuri, Neelam, Banganapalli, Badami, Suvarnarekha.', 'Newer: Mallika, Amrapali, Arka Aruna, Arka Puneet, Arka Anmol, Ratna, Sindhu.'],
        ],
    ],
    'guava' => [
        'name' => 'Guava', 'hindi' => 'अमरूद', 'group' => 'fruit', 'sow' => [6, 7, 8, 9], 'harvest' => [1, 11, 12],
        'sow_note' => 'Plant during the rains.',
        'summary' => 'A forgiving tree that bears well for about 15 years and lives for 30 to 40.',
        'facts' => ['Soil' => 'Any well-drained soil, ideally red loam', 'Soil pH' => '6.5 to 8.5', 'Temperature' => '23 to 28 °C for flowering', 'Yield' => '4 to 6 tonnes per acre at ten years'],
        'sections' => [
            'Climate' => ['It grows up to 1,500 m above sea level. Cool winter nights near 10 °C give the best fruit.', 'It tolerates salt, but not standing water. About 1,000 mm of rain a year is ideal.'],
            'Land preparation' => ['Plough deeply twice, 12 to 18 inches down. This breaks the hard pan and exposes soil pests to the sun.'],
            'Fertilizer' => ['Per pit: 15 to 20 kg farmyard manure and 1 kg neem cake. Increase manure as the tree ages.'],
            'Pruning' => ['Light pruning brings fresh, productive shoots.'],
            'Varieties' => ['Allahabad Safeda: the most widely grown, with soft white flesh.', 'Lucknow 49 (Sardar): semi-dwarf, sweet and keeps well.', 'Arka Amulya: medium fruit with white flesh, keeps well.', 'Kohir Safeda: large tree with large, round fruit.'],
        ],
    ],
    'grape' => [
        'name' => 'Grape', 'hindi' => 'अंगूर', 'group' => 'fruit', 'sow' => [1, 2, 3, 11, 12], 'harvest' => [2, 3, 4, 5],
        'sow_note' => 'November to January in peninsular India, February to March in the north.',
        'summary' => 'A temperate vine at home in peninsular India. Maharashtra grows most of the country’s crop.',
        'facts' => ['Soil' => 'Well-drained rich loam, at least 1 m deep', 'Soil pH' => '6.5 to 7.0', 'Yield' => '7 tonnes per acre a year for seedless, up to 20 for Pachadraksha'],
        'sections' => [
            'Climate' => ['Grapes do best where there is little or no rain while the fruit ripens.'],
            'Planting' => ['Dig trenches 2.5 feet deep and wide, running north to south, at least a month before planting.', 'In central Maharashtra and northern Karnataka, Thompson Seedless is planted at 1.8 × 2.4 m.'],
            'Fertilizer' => ['Manure twice after pruning. Give half the potash straight after pruning and the rest 60 days later.'],
            'Pruning' => ['The pruning schedule controls the quality of the bunches.'],
            'Varieties' => ['Thompson Seedless, Sonaka, Manik Chaman, Sharad Seedless, Flame Seedless, Anab-e-Shahi, Muscat, Pachadraksha, Arka Shyam, Arka Kanchan and Arka Hans.'],
        ],
    ],
];
