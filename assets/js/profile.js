import { likeDPost } from "./likepost.js";
import { openComment } from "./opencomment.js";

window.addEventListener("DOMContentLoaded", async () => {
  const postContainer = document.querySelector(".post-container");

  fetch("../api/get_user_posts.php")
    .then((res) => res.json())
    .then((posts) => {
      if (posts.length > 0) {
        postContainer.innerHTML = "";
        posts.forEach((post) => {
          postContainer.innerHTML += `
                <div class="post">
                    <div class="post-header">
                        <h2 class="post-title">${post.title}</h2>
                        <p class="post-date">${post.created_at}</p>
                        <div class="post-tags">
                            <button>${post.tags ?? ""}</button>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-description">
                          <p>${post.content}</p>
                        </div>
                        <div class="post-images">
                          <img src="../${
                            post.image ?? "#"
                          }" class="post-img" style="${
            post.image ? "" : "display:none;"
          }">
                        </div>
                      </div>
                      <div class="post-toolbar">
                        <div class="post-interact like-post" id="like-post" data-post-id="${
                          post.id
                        }">
                          <h4>Like <span id="likes-${post.id}">${
            post.likes
          }</span></h4>
                        </div>
                        <div id="${
                          post.id
                        }" class="post-interact post-comments" data-post-id="${
            post.id
          }">
                          <h4>Comments</h4>
                        </div>
                      </div>
                    </div>
                  `;
          openComment();
          likeDPost();
        });
      } else {
        postContainer.innerHTML = "<h3>No Post Found</h3>";
      }
    })
    .catch((err) => {
      console.error("Error loading posts:", err);
      postContainer.innerHTML = "<h3>Error loading posts</h3>";
    });
});
