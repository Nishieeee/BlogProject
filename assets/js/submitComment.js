const dialog = document.querySelector(".dialog");
const commentForm = document.querySelector("#commentForm");
const commentContainer = document.querySelector(".comments-lists");
commentForm.addEventListener("submit",async () => {
    const postId = dialog.dataset.postId;
    console.log(postId);
    const comment = commentForm.querySelector("input[name='comment']").value;
    const name = commentForm.querySelector("input[name='name']").value;

    const formData = new FormData();
    formData.append("post_id", postId);
    formData.append("name", name);
    formData.append("comment", comment);

    const res = await fetch("../api/comment_submit.php", {
        method: "POST",
        body: formData
    });

    const data = await res.json();
    if(data.success) {
        commentContainer.innerHTML += `
            <div class="comment-bubble"> 
                <div class="comments-list">
                    <p>${data.name}</p>
                    <p class="comment-date">${data.created_at}</p>
                    <div class="comment-content">
                        <p>
                         ${data.comment}
                        </p>
                    </div>
                </div>
            </div>
        `;
    }
});