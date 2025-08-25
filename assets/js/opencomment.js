export function openComment() {
  const openComments = document.querySelectorAll(".post-comments");
  const commentSection = document.querySelector(".dialog");
  const closeComSec = document.querySelector("#close-btn");
  const commentsContainer = document.querySelector(".comments-lists");
  
  openComments.forEach((button) => {
    button.addEventListener("click", () => {
      
      const post_id = button.dataset.postId;
      console.log(post_id);

      commentSection.dataset.postId = post_id;
      fetch(`../api/get_comments.php?post_id=${post_id}`)
        .then((res) => res.json())
        .then((comments) => {
          if (comments.length > 0) {
            //clear old comments first
            commentsContainer.innerHTML = " ";
            comments.forEach((comment) => {
              commentsContainer.innerHTML += `
                <div class="comment-bubble"> 
                  <div class="comments-list">
                      <p>${comment.name}</p>
                      <p class="comment-date">${comment.created_at}</p>
                      <div class="comment-content">
                          <p>
                            ${comment.comment}
                          </p>
                      </div>
                  </div>
                </div>
              `;
            });
          }
        });
      commentSection.classList.add("show-comments");
    });
  });

  closeComSec.addEventListener("click", () => {
    commentSection.classList.remove("show-comments");
  });
  window.addEventListener("click", (e) => {
    if (e.target === commentSection)
      commentSection.classList.remove("show-comments");
  });
}
