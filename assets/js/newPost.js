const newPost = document.querySelector("#post");

newPost.addEventListener("submit", async (e) => {
  e.preventDefault();

  const title = document.querySelector("input[name='title']").value;
  const content = document.querySelector("input[name='content']").value;
  const tag = document.querySelector("input[name='tag']").value;
  const imageInput = document.querySelector("input[name='image']");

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
      alert("Error: " + data.error);
    }
  } catch (err) {
    console.error("Fetch error:", err);
    alert("Something went wrong while posting");
  }
});
