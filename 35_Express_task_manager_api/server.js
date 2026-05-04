const express = require("express");
const app = express();

app.use(express.json());

// In-memory storage
let tasks = [];
let id = 1;

/* 1. ADD TASK */
app.post("/tasks", (req, res) => {
  const { title } = req.body;

  const task = {
    id: id++,
    title,
    status: "pending"
  };

  tasks.push(task);

  res.json({ message: "Task added", task });
});

/* 2. GET ALL TASKS */
app.get("/tasks", (req, res) => {
  res.json(tasks);
});

/* 3. UPDATE TASK STATUS */
app.put("/tasks/:id", (req, res) => {
  const task = tasks.find(t => t.id == req.params.id);

  if (!task) return res.json({ message: "Task not found" });

  task.status = req.body.status; // "completed" or "pending"

  res.json({ message: "Task updated", task });
});

/* 4. DELETE TASK */
app.delete("/tasks/:id", (req, res) => {
  tasks = tasks.filter(t => t.id != req.params.id);

  res.json({ message: "Task deleted" });
});

/* Start server */
app.listen(3000, () => console.log("Server running on port 3000"));