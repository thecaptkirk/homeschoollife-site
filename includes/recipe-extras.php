<?php
/**
 * What the first 13 recipes need beyond their own words, for recipe-move.php.
 * Used once per recipe. After that, everything is changed on the Recipes screen.
 *
 * levels: a food's words => 1 recommended, 2 optional. Everything else is needed.
 * adult: which steps an adult does, counting from 1. tools: number => level or stand-in.
 *
 * @package TM_Client_Site
 */

defined( 'ABSPATH' ) || exit;

return array(
	'pancakes'                 => array(
		'kind' => 'Pancakes and waffles', 'tags' => array( 90003 ), 'meal' => 'breakfast', 'groups' => array( 'breakfast' ), 'cuisine' => 'American', 'hands' => 15, 'cook' => 10,
		'adult' => array( 4, 5 ),
		'tools' => array( 70001 => 0, 70007 => 'or a griddle', 70014 => 0, 70018 => 'or a fork', 70016 => 0, 70017 => 0, 70019 => 0, 70022 => 2 ),
		'skills' => array( 80001, 80002, 80003, 80005 ),
		'ahead' => 'Mix the dry things the night before.', 'keep' => 'Refrigerate up to 3 days, or freeze up to 2 months. Reheat in the toaster.', 'swap' => 'Oil works in place of melted butter.',
		'fact' => 'The bubbles in a cooking pancake are carbon dioxide, the same gas that puts the fizz in soda. The baking powder makes it.', 'source' => 'Approved with the mockup, 2026-12-23',
	),
	'banana-muffins'           => array(
		'kind' => 'Muffins and breads', 'tags' => array( 90003 ), 'meal' => 'breakfast', 'groups' => array( 'breakfast', 'snacks', 'baking' ), 'cuisine' => 'American', 'hands' => 15, 'cook' => 25,
		'levels' => array( 'vanilla' => 1 ), 'adult' => array( 1, 5, 6 ),
		'tools' => array( 70002 => 0, 70003 => 'or a small pan', 70012 => 0, 70014 => 0, 70023 => 'or a potato masher', 70016 => 0, 70017 => 0, 70040 => 0, 70032 => 1, 70041 => 2 ),
		'skills' => array( 80001, 80009, 80003, 80005 ),
		'ahead' => 'Freeze brown bananas until baking day, then thaw them in a bowl.', 'keep' => 'Keep covered for 2 days, or freeze up to 2 months.', 'swap' => 'Oil works in place of melted butter.',
		'fact' => 'To a scientist, a banana is a berry and a strawberry is not.', 'source' => 'https://www.livescience.com/57477-why-are-bananas-considered-berries.html',
	),
	'overnight-oats'           => array(
		'kind' => 'Oats, yogurt, and fruit', 'tags' => array( 90004 ), 'meal' => 'breakfast', 'groups' => array( 'breakfast' ), 'cuisine' => 'American', 'hands' => 10, 'cook' => 0,
		'levels' => array( 'maple syrup' => 1, 'cinnamon' => 2, 'banana' => 1 ), 'adult' => array(),
		'tools' => array( 70005 => 0, 70033 => 'or bowls with lids', 70016 => 0, 70017 => 0, 70020 => 0 ),
		'skills' => array( 80010, 80001, 80002 ),
		'ahead' => 'Make up to 3 jars per person at once.', 'keep' => 'Refrigerate up to 3 days. Add the banana the day you eat them.', 'swap' => 'Honey works in place of maple syrup, but never for a baby under 1.',
		'fact' => 'Old-fashioned oats are whole oats that were steamed, then rolled flat.', 'source' => 'https://wholegrainscouncil.org (types of oats)',
	),
	'scrambled-eggs-and-toast' => array(
		'kind' => 'Eggs', 'tags' => array(), 'meal' => 'breakfast', 'groups' => array( 'breakfast' ), 'cuisine' => 'American', 'hands' => 5, 'cook' => 10,
		'levels' => array( 'milk' => 1 ), 'adult' => array( 2, 4, 5 ),
		'tools' => array( 70001 => 0, 70004 => 0, 70007 => 0, 70014 => 0, 70018 => 'or a fork', 70019 => 0, 70016 => 0, 70017 => 0 ),
		'skills' => array( 80003, 80005, 80010, 80008 ),
		'keep' => 'Best right away. Refrigerate leftovers within 2 hours and eat them within 3 days.', 'swap' => 'Oil works in place of butter in the pan.',
		'fact' => 'A hen needs about 24 to 26 hours to make one egg.', 'source' => 'https://poultry.extension.org/articles/poultry-related-youth-programs/how-many-eggs-can-a-chicken-lay-in-one-day/',
	),
	'quesadillas'              => array(
		'kind' => 'Quick hot lunches', 'tags' => array(), 'meal' => 'lunch', 'groups' => array( 'lunch', 'dinner' ), 'cuisine' => 'Mexican', 'hands' => 10, 'cook' => 10,
		'levels' => array( 'salsa' => 1 ), 'adult' => array( 1, 4, 5 ),
		'tools' => array( 70001 => 0, 70007 => 'or a griddle', 70027 => 0, 70028 => 0, 70016 => 0, 70017 => 0, 70019 => 0, 70039 => 'or a knife' ),
		'skills' => array( 80016, 80001, 80011 ),
		'keep' => 'Refrigerate within 2 hours and eat within 3 days. Reheat in a dry pan so they stay crisp.', 'swap' => 'Any canned bean works in place of black beans.',
		'fact' => 'Quesadilla comes from queso, the Spanish word for cheese.', 'source' => 'https://www.merriam-webster.com/dictionary/quesadilla',
	),
	'pasta-salad'              => array(
		'kind' => 'Salads and bowls', 'tags' => array( 90002, 90004, 90006, 90009 ), 'meal' => 'lunch', 'groups' => array( 'lunch', 'sides' ), 'hands' => 15, 'cook' => 15, 'cuisine' => 'American',
		'levels' => array( 'oregano' => 1 ), 'adult' => array( 1, 2 ),
		'tools' => array( 70001 => 0, 70009 => 0, 70028 => 0, 70024 => 0, 70025 => 0, 70014 => 0, 70033 => 0, 70016 => 0, 70017 => 0, 70020 => 0 ),
		'skills' => array( 80017, 80007, 80018, 80001 ),
		'ahead' => 'Make it the day before. Save a little dressing to stir in right before you eat.', 'keep' => 'Refrigerate up to 3 days.', 'swap' => 'Lemon juice works in place of vinegar.',
		'fact' => 'To a scientist, tomatoes and cucumbers are fruits, because they grow from a flower and hold the seeds.', 'source' => 'https://open.lib.umn.edu/horticulture/chapter/1-3-plant-parts-we-eat',
	),
	'taco-night'               => array(
		'kind' => 'Tacos', 'tags' => array(), 'meal' => 'dinner', 'groups' => array( 'dinner' ), 'cuisine' => 'Mexican', 'hands' => 10, 'cook' => 15,
		'levels' => array( 'cheese' => 1, 'lettuce' => 1, 'tomato' => 1, 'salsa' => 1 ), 'adult' => array( 1, 2, 3, 4 ),
		'tools' => array( 70001 => 0, 70007 => 0, 70003 => 0, 70020 => 0, 70024 => 0, 70025 => 0, 70015 => 0, 70016 => 0, 70017 => 0, 70030 => 0 ),
		'skills' => array( 80014, 80015, 80007, 80013 ),
		'ahead' => 'Cook the beef the day before and reheat it until it is steaming.', 'keep' => 'Refrigerate the beef within 2 hours and eat it within 3 days.', 'swap' => 'Ground turkey works in place of beef. Cook it to 165°F.',
		'fact' => 'Cumin and carrots belong to the same plant family.', 'source' => 'https://en.wikipedia.org/wiki/Cumin and https://en.wikipedia.org/wiki/Apiaceae',
	),
	'sheet-pan-chicken'        => array(
		'kind' => 'Chicken', 'tags' => array(), 'meal' => 'dinner', 'groups' => array( 'dinner' ), 'cuisine' => 'American', 'hands' => 15, 'cook' => 40,
		'levels' => array( 'garlic powder' => 1, 'paprika' => 1 ), 'adult' => array( 1, 2, 3, 4, 5, 6 ),
		'tools' => array( 70002 => 0, 70010 => 0, 70024 => 0, 70025 => 0, 70014 => 0, 70017 => 0, 70016 => 0, 70040 => 0, 70030 => 0, 70031 => 1 ),
		'skills' => array( 80009, 80007, 80013, 80005 ),
		'ahead' => 'Scrub the potatoes and cut the broccoli in the morning.', 'keep' => 'Refrigerate within 2 hours and eat within 3 days.', 'swap' => 'Carrots work in place of potatoes, and take about as long.',
		'fact' => 'The part of a potato we eat is not a root. It is a thick underground stem.', 'source' => 'https://open.lib.umn.edu/horticulture/chapter/1-3-plant-parts-we-eat',
	),
	'spaghetti'                => array(
		'kind' => 'Pasta', 'tags' => array( 90003 ), 'meal' => 'dinner', 'groups' => array( 'dinner' ), 'cuisine' => 'Italian', 'hands' => 10, 'cook' => 30,
		'levels' => array( 'basil' => 1, 'Parmesan' => 1 ), 'adult' => array( 1, 2, 3, 4 ),
		'tools' => array( 70001 => 0, 70009 => 0, 70007 => 0, 70028 => 0, 70024 => 0, 70025 => 0, 70027 => 0, 70017 => 0, 70020 => 0, 70030 => 0 ),
		'skills' => array( 80012, 80011, 80001, 80005 ),
		'ahead' => 'Make the sauce up to 3 days ahead.', 'keep' => 'Refrigerate within 2 hours and eat within 3 days, or freeze the sauce up to 3 months.', 'swap' => 'Ground turkey works in place of beef. Cook it to 165°F.',
		'fact' => 'To a scientist, a tomato is a berry.', 'source' => 'https://www.livescience.com/57477-why-are-bananas-considered-berries.html',
	),
	'homemade-pizza'           => array(
		'kind' => 'Pizza and more', 'tags' => array(), 'meal' => 'dinner', 'groups' => array( 'dinner', 'baking' ), 'cuisine' => 'Italian', 'hands' => 30, 'cook' => 15, 'wait' => 60,
		'levels' => array( 'sugar' => 1 ), 'adult' => array( 4, 6 ),
		'tools' => array( 70002 => 0, 70010 => 0, 70014 => 0, 70020 => 0, 70016 => 0, 70017 => 0, 70040 => 0, 70039 => 'or a knife', 70031 => 1 ),
		'skills' => array( 80006, 80018, 80001, 80009 ),
		'ahead' => 'Let the dough rise in the fridge overnight, covered, in place of the warm hour.', 'keep' => 'Refrigerate slices within 2 hours and eat them within 3 days.', 'swap' => 'Any melting cheese works in place of mozzarella.',
		'fact' => 'Mozzarella comes from mozzare, an Italian word that means “to cut off.” Cheesemakers cut the soft, stretchy cheese into pieces.', 'source' => 'https://www.merriam-webster.com/dictionary/mozzarella and https://en.wikipedia.org/wiki/Mozzarella',
	),
	'chicken-noodle-soup'      => array(
		'kind' => 'Soups', 'tags' => array( 90001, 90011 ), 'meal' => 'dinner', 'groups' => array( 'lunch', 'dinner' ), 'cuisine' => 'American', 'hands' => 15, 'cook' => 35,
		'adult' => array( 1, 2, 3, 5, 6 ),
		'tools' => array( 70001 => 0, 70009 => 0, 70024 => 0, 70025 => 0, 70016 => 0, 70017 => 0, 70020 => 0, 70023 => 0, 70030 => 0, 70022 => 0, 70026 => 1 ),
		'skills' => array( 80020, 80007, 80013, 80014 ),
		'ahead' => 'Cut the vegetables the day before.', 'keep' => 'Refrigerate up to 3 days. The noodles soak up broth, so add a splash of water when you reheat it.', 'swap' => 'Any small pasta works in place of egg noodles.',
		'fact' => 'The first carrots people grew were purple and yellow. Orange ones came later.', 'source' => 'https://www.hort.purdue.edu/NEWCROP/pdfs/ch5102-carrot.pdf',
	),
	'fried-rice'               => array(
		'kind' => 'Quick hot lunches', 'tags' => array(), 'meal' => 'dinner', 'groups' => array( 'lunch', 'dinner' ), 'cuisine' => 'Chinese', 'hands' => 10, 'cook' => 10,
		'levels' => array( 'green onions' => 2 ), 'adult' => array( 2, 3, 4, 5 ),
		'tools' => array( 70001 => 0, 70007 => 'or a wok', 70019 => 0, 70016 => 0, 70017 => 0, 70024 => 2, 70025 => 2 ),
		'skills' => array( 80010, 80019, 80003, 80017 ),
		'ahead' => 'Cook the rice the day before and refrigerate it right away.', 'keep' => 'Refrigerate within 2 hours and eat within 3 days. Reheat until it is steaming.', 'swap' => 'Any frozen vegetables work in place of peas and carrots.',
		'fact' => 'Rice is a main food for more than half of the people in the world.', 'source' => 'https://en.wikipedia.org/wiki/Rice and https://www.ncbi.nlm.nih.gov/pmc/articles/PMC11611556/',
	),
	'trail-mix'                => array(
		'kind' => 'Snacks', 'tags' => array( 90002, 90004 ), 'meal' => 'snack', 'groups' => array( 'snacks' ), 'cuisine' => 'American', 'hands' => 5, 'cook' => 0,
		'levels' => array( 'chocolate chips' => 2 ), 'adult' => array(),
		'tools' => array( 70014 => 0, 70016 => 0, 70020 => 0, 70033 => 'or small bags' ),
		'skills' => array( 80002, 80001, 80011 ),
		'keep' => 'Keep for about 2 weeks with the lid on.', 'swap' => 'Dried cranberries work in place of raisins.',
		'fact' => 'Raisins are dried grapes. It takes more than 4 pounds of grapes to make 1 pound of raisins.', 'source' => 'https://www.cooksinfo.com/raisins (4 to 4.5 pounds)',
	),
);
