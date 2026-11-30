<p><?=$totalJokes?> jokes have been submitted to the Internet Joke Database.</p>
<?php
foreach($jokes as $joke): ?>
        <blockquote>
        <p>
        <?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?>
        <br /><?=htmlspecialchars($joke['categoryName'], ENT_QUOTES, 'UTF-8')?>
        <?php if (!empty($joke['name'])): ?>
            (by <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8')?></a>)
        <?php endif; ?>
        </p>
        </blockquote>
        <?php endforeach;?>
