const newPost = document.querySelector("#post");

newPost.addEventListener("submit", async (e) => {
  e.preventDefault();
  let has_error = false;

  const title = document.querySelector("input[name='title']").value;
  if (title === "") {
    document.querySelector("#title_error").innerHTML = "Please provide a title";
    has_error = true;
  }
  const content = document.querySelector("#content").value;
  // if (content === "") {
  // }
  const tag = document.querySelector("input[name='tag']").value;
  // if (tag === "") {
  // }
  const imageInput = document.querySelector("input[name='image']");

  if (!has_error) {
    const formData = new FormData();
    formData.append("title", title);
    formData.append("content", content);
    formData.append("tag", tag);

    if (imageInput.files.length > 0) {
      formData.append("image", imageInput.files[0]);
    }

    try {
      const res = await fetch("../api/add_post.php", {
        method: "POST",
        body: formData,
      });

      const data = await res.json();

      if (data.success) {
        alert("Posted!");
        window.location.href = "index.php";
      } else {
        document.querySelector('#post_error').innerHTML = `Error: ${data.error}`;
      }
    } catch (err) {
      console.error("Fetch error:", err);
      alert("Something went wrong while posting");
    }
  }
});
