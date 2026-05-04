const express = require("express");
const app = express();

app.use(express.json()); // for JSON input

// 3. In-memory storage
let blogs = [];
let id = 1;

/* 2. CREATE blog */
app.post("/blogs", (req, res) => {
  const { title, content } = req.body;

  const blog = { id: id++, title, content };
  blogs.push(blog);

  res.json({ message: "Blog created", blog });
});

/* 2. READ all blogs */
app.get("/blogs", (req, res) => {
  res.json(blogs);
});

/* 2. READ single blog */
app.get("/blogs/:id", (req, res) => {
  const blog = blogs.find(b => b.id == req.params.id);

  if (!blog) return res.json({ message: "Not found" });

  res.json(blog);
});

/* 2. UPDATE blog */
app.put("/blogs/:id", (req, res) => {
  const blog = blogs.find(b => b.id == req.params.id);

  if (!blog) return res.json({ message: "Not found" });

  blog.title = req.body.title;
  blog.content = req.body.content;

  res.json({ message: "Updated", blog });
});

/* 2. DELETE blog */
app.delete("/blogs/:id", (req, res) => {
  blogs = blogs.filter(b => b.id != req.params.id);

  res.json({ message: "Deleted" });
});

// 1. Start server
app.listen(3000, () => console.log("Server running on port 3000"));