import React from "react";

function Student({ student, marks, handleChange }) 
{
  return (
    <div>
      <h3>{student.name}</h3>
      <p>{student.course}</p>

      {[1, 2, 3, 4].map((i) => (
        <div key={i}>
          <h4>Subject {i}</h4>
          MSE:
          <input
            name={`sub${i}_mse`}
            value={marks[`sub${i}_mse`]}
            onChange={handleChange}
          />
          ESE:
          <input
            name={`sub${i}_ese`}
            value={marks[`sub${i}_ese`]}
            onChange={handleChange}
          />
        </div>
      ))}
    </div>
  );
}

export default Student;