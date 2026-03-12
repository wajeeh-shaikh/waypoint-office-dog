<?php
/*
Template Name: Dogs Page
*/
?>

<?php get_header(); ?>



    <!-- Header -->
    <div class="py-8 px-4 text-center">
        <div class="max-w-7xl mx-auto ">
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-800 mb-2">
                <?php echo the_field('section_title'); ?>
            </h1>
            <p class="text-lg text-gray-600">
               <?php echo the_field('section_description'); ?>
            </p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="max-w-7xl mx-auto px-4 mb-8">
        <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-lg p-6 border border-orange-100">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div class="relative">
                    <input
                        type="text"
                        id="search-input"
                        placeholder="Search by name..."
                        class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-transparent transition-all"
                    />
                    <span class="absolute left-3 top-3.5 text-gray-400">🔍</span>
                </div>

                <!-- Breed Filter -->
                <div class="relative">
                    <select
                        id="breed-filter"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-400 focus:border-transparent transition-all appearance-none bg-white"
                    >
                        <option value="">
                            <?php echo the_field('all_breeds_search_text'); ?>
                        </option>
                    </select>
                    <span class="absolute right-3 top-3.5 text-gray-400 pointer-events-none">▼</span>
                </div>

                <!-- Allergy Filter -->
                <div class="flex items-center justify-center bg-orange-50 rounded-lg px-4 py-3 border border-orange-200">
                    <label class="flex items-center cursor-pointer">
                        <input
                            type="checkbox"
                            id="allergy-filter"
                            class="w-5 h-5 text-orange-500 rounded focus:ring-2 focus:ring-orange-400 cursor-pointer"
                        />
                        <span class="ml-3 text-gray-700 font-medium">
                            <?php echo the_field('dogs_with_allergies'); ?>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Load dogs data now so the featured card can render.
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
                'favoriteFood' => get_sub_field('favourite_food'),
                'favoriteToy' => get_sub_field('favourite_toy'),
                'foodAllergies' => get_sub_field('food_allergies'),
            ];
        }
    }

    // Use the first dog as the featured dog.
    $featured_dog = ! empty( $dogs_data ) ? $dogs_data[0] : null;
    ?>


    <!-- Featured Dog Section -->
    <div class="max-w-7xl mx-auto px-4 mb-12">
        <div class="text-center mb-6">
            <span class="inline-block bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-6 py-2 rounded-full font-bold text-sm tracking-wide shadow-lg">
            <?php echo the_field('featured_dog_title'); ?>
            </span>
        </div>
        <div id="featured-dog" class="featured-dog-card">
            <?php
            // Pick the oldest dog by birthdate (earliest date) as the featured dog.
            $featured_dog = null;
            $oldest_timestamp = PHP_INT_MAX;
            $oldest_index = null;

            foreach ( $dogs_data as $index => $dog ) {
                if ( empty( $dog['birthDate'] ) ) {
                    continue;
                }

                $ts = strtotime( $dog['birthDate'] );
                if ( $ts !== false && $ts < $oldest_timestamp ) {
                    $oldest_timestamp = $ts;
                    $oldest_index = $index;
                }
            }

            if ( $oldest_index !== null ) {
                $featured_dog = $dogs_data[ $oldest_index ];
                unset( $dogs_data[ $oldest_index ] );
                $dogs_data = array_values( $dogs_data );
            } elseif ( ! empty( $dogs_data ) ) {
                // Fallback to first dog if no birthdates are valid.
                $featured_dog = $dogs_data[0];
                array_shift( $dogs_data );
            }

            if ( $featured_dog ) :
                $birthDate = ! empty( $featured_dog['birthDate'] ) ? new DateTime( $featured_dog['birthDate'] ) : null;
                $age = $birthDate ? $birthDate->diff( new DateTime() )->y : '';
            ?>
            <div class="slide-in">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div>
                        <img src="<?php echo esc_attr( $featured_dog['picture'] ); ?>" alt="<?php echo esc_attr( $featured_dog['name'] ); ?>" class="featured-dog-image" />
                    </div>
                    <div class="space-y-4">
                        <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-yellow-600 to-orange-600 bg-clip-text text-transparent">
                           <?php echo esc_html( $featured_dog['name'] ); ?>
                        </h2>
                        <div class="space-y-3 text-lg">
                            <div class="info-item">
                                <span class="info-icon text-2xl">🐕</span>
                                <div>
                                    <span class="info-label">Breed:</span> <?php echo esc_html( $featured_dog['breed'] ); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <span class="info-icon text-2xl">🎂</span>
                                <div>
                                    <span class="info-label">Born:</span> <?php echo esc_html( $featured_dog['birthDate'] ); ?>
                                    <div class="text-sm text-gray-600 mt-1"><?php echo esc_html( $age ); ?> years old - Our most senior pup!</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <span class="info-icon text-2xl">👤</span>
                                <div>
                                    <span class="info-label">Owner:</span> <?php echo esc_html( $featured_dog['ownerName'] ); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <span class="info-icon text-2xl">🍖</span>
                                <div>
                                    <span class="info-label">Favorite Food:</span> <?php echo esc_html( $featured_dog['favoriteFood'] ); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <span class="info-icon text-2xl">🎾</span>
                                <div>
                                    <span class="info-label">Favorite Toy:</span> <?php echo esc_html( $featured_dog['favoriteToy'] ); ?>
                                </div>
                            </div>
                            <?php if ( ! empty( $featured_dog['foodAllergies'] ) ) : ?>
                                <div class="allergy-badge text-base">
                                    ⚠️ Food Allergies: <?php echo esc_html( $featured_dog['foodAllergies'] ); ?>
                                </div>
                            <?php else : ?>
                                <div class="flex items-center gap-2 text-green-700 bg-green-50 px-4 py-2 rounded-lg border border-green-200">
                                    <span class="text-xl">✓</span>
                                    <span class="font-medium">No known food allergies</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>



    <!-- All Dogs Grid -->
    <main class="max-w-7xl mx-auto px-4 pb-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-6"><?php echo the_field('dog_title'); ?></h2>
        <div id="dogs-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Dogs will be inserted here -->
        </div>

        <script>
          window.dogs = <?php echo wp_json_encode( array_slice( $dogs_data, 1 ) ); ?>;
        </script>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-16">
            <div class="text-6xl mb-4">🐕</div>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2"><?php echo the_field('no_dogs_found')?></h3>
            <p class="text-gray-500"><?php echo the_field('adjusting_filters')?></p>
        </div>
    </main>


<?php get_footer(); ?>