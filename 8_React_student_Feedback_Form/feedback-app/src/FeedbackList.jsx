import React from "react";

function FeedbackList({ feedbacks }) {
  return (
    <div className="card">
      <h2>Feedback Dashboard</h2>

      {feedbacks.length === 0 ? (
        <p className="empty">No feedback submitted yet</p>
      ) : (
        <div className="feedback-list">
          {feedbacks.map((item, index) => (
            <div className="feedback-item" key={index}>
              <h3>{item.name}</h3>
              <p><strong>Email:</strong> {item.email}</p>
              <p><strong>PRN:</strong> {item.prn}</p>
              <p><strong>Course:</strong> {item.course}</p>
              <p className="message">{item.message}</p>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export default FeedbackList;