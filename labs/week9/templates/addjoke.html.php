<form action="" method="post">
    <label for="joketext">Type your joke here:</label>
    <textarea id="joketext" name="joketext" rows="3" cols="40"></textarea>
    <label for="authorid">Author:</label>
    <select id="authorid" name="authorid" required>
        <option value="">select an author</option>
        <?php foreach($authors as $author): ?>
            <option value="<?=$author['id']?>"><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>
    <label for="categoryid">Category:</label>
    <select id="categoryid" name="categoryid" required>
        <option value="">select a category</option>
        <?php foreach($categories as $category): ?>
            <option value="<?=$category['id']?>"><?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" name="submit" value="Add">
</form>
