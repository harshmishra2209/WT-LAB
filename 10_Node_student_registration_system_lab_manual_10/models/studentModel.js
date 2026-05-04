const db = require("../config/db");

exports.createStudent = (student, callback) => {
  const sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
  db.query(sql, [student.name, student.email, student.course], callback);
};

exports.getAllStudents = (callback) => {
  const sql = "SELECT * FROM students";
  db.query(sql, callback);
};