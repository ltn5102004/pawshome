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

        <a href="editjoke.php?id=<?=$joke['id']?>">Edit</a>
        </p>
        <form action="deletejoke.php" method="post">
                <input type="hidden" name="id" value="<?=$joke['id']?>">
                <input type="submit" value="Delete">
        </form>
        </blockquote>
        <?php endforeach;?>
