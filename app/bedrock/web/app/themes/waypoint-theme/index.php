<?php
/*
Template Name: Home Page
*/
?>
<?php get_header(); ?>

    <!-- Hero Section -->
    <header class="py-12 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-block mb-4 animate-bounce-slow">
                <span class="text-6xl"><?php echo the_field('hero_emoji'); ?></span>
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-800 mb-4">
               <?php echo the_field('hero_title'); ?>
            </h1>
            <p class="text-xl text-gray-600 mb-2" id="current-month">
                Loading...
            </p>
            <p class="text-lg text-gray-500" id="birthday-count">
                Loading...
            </p>
        </div>
    </header>

    <!-- Birthday Dogs Grid -->
    <main class="max-w-7xl mx-auto px-4 pb-16">
        <!-- Dogs will be inserted here -->
        <div id="birthday-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
        </div>

        <?php
        // Load dogs data from the ACF repeater on this page.
        $dogs_data = [];
        if ( have_rows('dogs', 'options') ) {
            while ( have_rows('dogs', 'options') ) {
                the_row();

                $picture = get_sub_field('picture');
                $dogs_data[] = [
                    'name' => get_sub_field('name'),
                    'picture' => isset($picture['url']) ? $picture['url'] : '',
                    'birthDate' => get_sub_field('birthdate') ? date('Y-m-d', strtotime(get_sub_field('birthdate'))) : '',
                    'breed' => get_sub_field('breed'),
                    'ownerName' => get_sub_field('owner_name'),
                    'favoritefood' => get_sub_field('favourite_food'),
                    'favoritetoy' => get_sub_field('favourite_toy'),
                    'foodAllergies' => get_sub_field('food_allergies'),
                ];
            }
        }
        ?>
        <script>
          window.dogs = <?php echo wp_json_encode($dogs_data); ?>;
        </script>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-16">
            <div class="text-6xl mb-4">🎂</div>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">No Birthdays This Month</h3>
            <p class="text-gray-500">Check back next month for more celebrations!</p>
        </div>
    </main>

   
<?php get_footer(); ?>