const loginForm = document.querySelector(".loginForm");

loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const username = loginForm.querySelector("input[name='username']").value;

  const password = loginForm.querySelector("input[name='password']").value;

  const formData = new FormData();
  formData.append("username", username);
  formData.append("password", password);

  console.log(username);
  console.log(password);
  const res = await fetch("../api/auth/login.php", {
    method: "POST",
    body: formData,
  });
  e.preventDefault();
  const data = await res.json();

  if (data.success) {
    alert("Log in Success");
    window.location.href = "index.php";
  } else {
    alert("Error: ", data.error);
  }
});

