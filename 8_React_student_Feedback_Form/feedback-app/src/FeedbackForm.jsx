import React, { useState, useRef, useEffect } from "react";

function FeedbackForm({ addFeedback }) {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    prn: "",
    course: "",
    message: ""
  });

  const [errors, setErrors] = useState({});
  const nameRef = useRef();

  useEffect(() => {
    nameRef.current.focus();
  }, []);

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const validate = () => {
    let tempErrors = {};

    if (!formData.name) tempErrors.name = "Name is required";
    if (!formData.email.includes("@")) tempErrors.email = "Valid email required";
    if (!formData.prn) tempErrors.prn = "PRN required";
    if (!formData.course) tempErrors.course = "Course required";
    if (!formData.message) tempErrors.message = "Feedback required";

    setErrors(tempErrors);
    return Object.keys(tempErrors).length === 0;
  };

  const handleSubmit = (e) => {
    e.preventDefault();

    if (validate()) {
      addFeedback(formData);

      setFormData({
        name: "",
        email: "",
        prn: "",
        course: "",
        message: ""
      });

      setErrors({});
      nameRef.current.focus();
    }
  };

  return (
    <div className="card">
      <h2>Submit Feedback</h2>

      <form onSubmit={handleSubmit} className="form">
        <input
          ref={nameRef}
          type="text"
          name="name"
          placeholder="Full Name"
          value={formData.name}
          onChange={handleChange}
        />
        <span className="error">{errors.name}</span>

        <input
          type="email"
          name="email"
          placeholder="Email Address"
          value={formData.email}
          onChange={handleChange}
        />
        <span className="error">{errors.email}</span>

        <input
          type="text"
          name="prn"
          placeholder="PRN"
          value={formData.prn}
          onChange={handleChange}
        />
        <span className="error">{errors.prn}</span>

        <input
          type="text"
          name="course"
          placeholder="Course Name"
          value={formData.course}
          onChange={handleChange}
        />
        <span className="error">{errors.course}</span>

        <textarea
          name="message"
          placeholder="Write your feedback..."
          value={formData.message}
          onChange={handleChange}
        />
        <span className="error">{errors.message}</span>

        <button type="submit">Submit Feedback</button>
      </form>
    </div>
  );
}

export default FeedbackForm;