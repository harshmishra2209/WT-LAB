import React, { useState } from "react";
import Student from "./Student";
import Result from "./Result";

function App() {
  const [student, setStudent] = useState({
    name: "Batman",
    course: "BTech"
  });

  const [marks, setMarks] = useState({
    sub1_mse: "", sub1_ese: "",
    sub2_mse: "", sub2_ese: "",
    sub3_mse: "", sub3_ese: "",
    sub4_mse: "", sub4_ese: ""
  });

  const handleChange = (e) => {
    setMarks({ ...marks, [e.target.name]: e.target.value });
  };

  const saveData = () => {
    fetch("http://localhost/vit_results_07/save.php", {
      method: "POST",
      body: JSON.stringify({ ...student, ...marks })
    });
  };

  return (
    <div style={{ padding: "20px" }}>
      <h2>VIT Result System</h2>

      <Student student={student} marks={marks} handleChange={handleChange} />

      <Result marks={marks} />

      <button onClick={saveData}>Save</button>
    </div>
  );
}

export default App;