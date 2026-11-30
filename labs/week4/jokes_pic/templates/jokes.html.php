<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of jokes with pictures</title>
</head>
<body>
    <?php if (isset($error)): ?>
        <p><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p>
    <?php else: ?>
        <!-- Source: W3Schools (no date) HTML Tables. https://www.w3schools.com/html/html_tables.asp -->
        <table border="1">
        <?php foreach ($jokes as $joke): ?>
        <tr>
            <td width="300"><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></td>
            <!-- Source: W3Schools (no date) PHP strtotime() Function. https://www.w3schools.com/php/func_date_strtotime.asp -->
            <td width="150"><?php $display_date = date('D d M Y', strtotime($joke['jokedate'])) ?>
            <?=htmlspecialchars($display_date, ENT_QUOTES, 'UTF-8')?></td>
            <td width="150">
            <img height="100" src="images/<?=htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8')?>" alt="<?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?>"></td>
        </tr>
        <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
