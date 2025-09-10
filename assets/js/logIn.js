const loginForm = document.querySelector(".loginForm");

loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const username = loginForm.querySelector("input[name='username']").value;

  const password = loginForm.querySelector("input[name='password']").value;
  const login_err = loginForm.querySelector("#login_error");

   const success_dialog = document.querySelector(".dialog");
   
  const formData = new FormData();
  formData.append("username", username);
  formData.append("password", password);

  const res = await fetch("../api/auth/login.php", {
    method: "POST",
    body: formData,
  });
  e.preventDefault();
  const data = await res.json();

  if (data.success) {
    success_dialog.classList.add("show-success");
  } else {
    login_err.innerHTML = `${data.error}`;
  }
});

