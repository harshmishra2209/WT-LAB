const Student = require("../models/studentModel");


exports.addStudent = (req, res) => {
  const { name, email, course } = req.body;

  if (!name || !email || !course) {
    return res.status(400).json({ message: "All fields are required" });
  }

  Student.createStudent({ name, email, course }, (err, result) => {
    if (err) {
      return res.status(500).json({ error: err });
    }

    res.json({ message: "Student added successfully" });
  });
};

exports.getStudents = (req, res) => {
  Student.getAllStudents((err, results) => {
    if (err) {
      return res.status(500).json({ error: err });
    }

    res.json(results);
  });
};