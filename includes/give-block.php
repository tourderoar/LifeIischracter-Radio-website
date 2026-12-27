<?php
/**
 * Life is Character Radio - Give block
 *
 * Location: /includes/give-block.php
 *
 * Shown near the bottom of the homepage, the episodes page and every blog post.
 * Set $giveContext before including: 'episode', 'post' or 'ministry'.
 * All Give buttons use the short link /give, a Cloudflare redirect to the
 * Stripe giving page, so the destination can change in one place.
 */
$giveContext = $giveContext ?? 'episode';
$giveLine = [
    'episode'  => 'If this episode encouraged you, would you help us share hope with someone else?',
    'post'     => 'If this post encouraged you, would you help us share hope with someone else?',
    'ministry' => 'If this ministry has encouraged you, would you help us share hope with someone else?',
][$giveContext] ?? 'If this episode encouraged you, would you help us share hope with someone else?';
?>
<!-- Give block -->
<section class="py-14 bg-gray-900">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <div class="rounded-xl p-8 md:p-10 border" style="border-color:rgba(212,167,44,0.4);background-color:#0B1F3A;">
            <i class="fas fa-hand-holding-heart text-3xl mb-4" style="color:#D4A72C;"></i>
            <p class="text-lg md:text-xl text-gray-200 mb-6">
                Life iS Character Radio is listener-supported. <?= htmlspecialchars($giveLine) ?>
            </p>
            <a href="https://lifeischaracterradio.com/give"
               class="inline-block px-10 py-3 rounded-lg font-bold text-lg transition-opacity hover:opacity-90"
               style="background-color:#D4A72C;color:#0B1F3A;">
                Give
            </a>
            <p class="text-xs text-gray-400 mt-4">
                Life is Character is a 501(c)(3) nonprofit. Gifts are tax-deductible to the extent allowed by law.
            </p>
        </div>
    </div>
</section>
