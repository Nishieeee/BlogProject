<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Post | BlogSite</title>
    <link rel="stylesheet" href="../assets/styles/postpage.css">
</head>
<body>
    <main>
        <form id="post" class="post-form">
            <div class="post-container">
                <div class="post-header">
                    <h1>Hello, User 👋</h1>
                    <p>Share your thoughts with the community ✨</p>
                </div>

                <div class="form-group">
                    <label for="title">Post Title</label>
                    <input type="text" name="title" id="title" placeholder="Enter a catchy title" required>
                </div>

                <div class="form-group">
                    <label for="content">Content</label>
                    <textarea name="content" id="content" rows="5" placeholder="What's on your mind?" required></textarea>
                </div>

                <div class="form-group">
                    <label for="tag">Tags</label>
                    <input type="text" name="tag" id="tag" placeholder="e.g. #coding, #travel">
                </div>

                <div class="form-group">
                    <label for="image">Upload Image</label>
                    <input type="file" name="image" id="image" accept="image/*">
                </div>

                <div class="submit-btn">
                    <input type="submit" value="Publish Post" name="submit">
                </div>
            </div>
        </form>
    </main>
</body>
</html>