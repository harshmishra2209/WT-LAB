import React, { useState } from "react";
import FeedbackForm from "./FeedbackForm";
import FeedbackList from "./FeedbackList";

function App() {
  const [feedbacks, setFeedbacks] = useState([]);

  const addFeedback = (data) => {
    setFeedbacks((prev) => [...prev, data]);
  };

  return (
    <div className="container">
      <h1>Student Feedback System</h1>

      <div className="grid">
        <FeedbackForm addFeedback={addFeedback} />
        <FeedbackList feedbacks={feedbacks} />
      </div>
    </div>
  );
}

export default App;