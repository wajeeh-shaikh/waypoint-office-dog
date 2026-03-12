<!-- Footer -->
<footer class="bg-white/60 backdrop-blur-sm border-t py-3">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-gray-600">
            <?php echo the_field('footer_text', 'option'); ?>
             <span class="text-red-500"><?php echo the_field('footer_heart_icon', 'option'); ?></span>
        </p>

        <p class="text-sm text-gray-500 mt-2">
            <?php echo the_field('footer_copyright', 'option'); ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>