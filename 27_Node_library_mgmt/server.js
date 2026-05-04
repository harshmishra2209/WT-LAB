const express = require("express");
const cors = require("cors");
const db = require("./db");

const app = express();
app.use(cors());
app.use(express.json());

/* 2. Insert Book */
app.post("/api/books/add", (req, res) => {
  const { title, author, year } = req.body;

  const sql = "INSERT INTO books (title, author, year) VALUES (?, ?, ?)";
  db.query(sql, [title, author, year], (err, result) => {
    if (err) return res.send(err);
    res.send("Book Added");
  });
});

/* 3. Get All Books */
app.get("/api/books/all", (req, res) => {
  db.query("SELECT * FROM books", (err, result) => {
    if (err) return res.send(err);
    res.json(result);
  });
});

app.listen(3000, () => console.log("Server running on port 3000"));