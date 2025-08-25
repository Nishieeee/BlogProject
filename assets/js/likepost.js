export function likeDPost() {
  const likeBtn = document.querySelectorAll(".like-post");
  likeBtn.forEach((btn) => {
    btn.addEventListener("click", () => {
      const postId = btn.dataset.postId;
      btn.classList.add(".liked-post");
      likePost(postId);  
    });
  });
}

async function likePost(postId) {
  const res = await fetch("../api/likePost.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      post_id: postId,
    }),
  });
  const data = await res.json();
  if (data.success) {
    document.querySelector(`#likes-${postId}`).innerText = data.likes;
  } else {
    alert("Error: " + data.error);
  }
}
