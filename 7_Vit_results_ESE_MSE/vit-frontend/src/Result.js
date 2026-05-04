import React from "react";

function Result({ marks }) 
{
  let total = 0;

  for (let i = 1; i <= 4; i++) {
    let mse = parseInt(marks[`sub${i}_mse`] || 0);
    let ese = parseInt(marks[`sub${i}_ese`] || 0);

    total += mse * 0.3 + ese * 0.7;
  }

  let percentage = total / 4;
  let status = percentage >= 40 ? "PASS" : "FAIL";

  return (
    <div>
      <h3>Total: {total.toFixed(2)}</h3>
      <h3>Percentage: {percentage.toFixed(2)}</h3>
      <h2>Status: {status}</h2>
    </div>
  );
}

export default Result;