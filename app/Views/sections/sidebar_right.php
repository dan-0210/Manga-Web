<div class="sidebar-ads">
    <?php
    $adModel = new \App\Models\AdModel();
    $rightAds = $adModel->getAdsByPosition('right_sidebar', 'active');
    ?>
    
    <?php if (!empty($rightAds)): ?>
        <?php foreach ($rightAds as $ad): ?>
            <div class="ad-item" data-ad-id="<?= $ad['id'] ?>">
                <?php if ($ad['link_url']): ?>
                    <a href="<?= base_url('admin/ads/track-click/' . $ad['id']) ?>" 
                       target="_blank" class="ad-link">
                <?php endif; ?>
                
                <img src="<?= base_url($ad['image_url']) ?>" 
                     alt="<?= esc($ad['title']) ?>" 
                     class="ad-image"
                     onerror="this.style.display='none'">
                
                <?php if ($ad['title']): ?>
                    <div class="ad-title"><?= esc($ad['title']) ?></div>
                <?php endif; ?>
                
                <?php if ($ad['content']): ?>
                    <div class="ad-content"><?= esc($ad['content']) ?></div>
                <?php endif; ?>
                
                <?php if ($ad['link_url']): ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
    <?php endif; ?>
</div>