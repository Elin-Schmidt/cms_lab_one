<?php
get_header();
?>
<div class="container" style="text-align:center; margin: 6rem auto; min-height: 50vh;">
    <h1 style="font-size:3rem; color:#c62828; margin-bottom:1.5rem;">Oj då! Sidan kunde inte hittas.</h1>
    <p style="font-size:1.3rem; color:#333; margin-bottom:2.5rem;">Sidan du letar efter finns inte eller har flyttats.
    </p>
    <a href="<?php echo esc_url(home_url('/')); ?>"
        style="display:inline-block; background:#c62828; color:#fff; font-size:1.2rem; padding:0.8em 2em; border-radius:8px; text-decoration:none; font-weight:600; box-shadow:0 2px 8px #c6282822;">Till
        startsidan</a>
</div>
<?php get_footer(); ?>
