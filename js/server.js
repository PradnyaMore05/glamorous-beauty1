
const express = require('express');
const mongoose = require('mongoose');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

// Local MongoDB URI
const mongoURI = 'mongodb://127.0.0.1:27017/appointments';

mongoose.connect(mongoURI, { useNewUrlParser: true, useUnifiedTopology: true })
  .then(() => console.log('✅ MongoDB Connected via Compass'))
  .catch(err => console.error('❌ MongoDB Connection Error:', err));

const appointmentSchema = new mongoose.Schema({
  name: String,
  number:BigInt,
  email: String,
  date: String,
  time: String,
  select: String,
  message: String
});

const Appointment = mongoose.model('Booking', appointmentSchema);

app.post('/book', async (req, res) => {
  try {
    const appointment = new Appointment(req.body);
    await appointment.save();
    res.json({ message: 'Appointment booked and saved!' });
  } catch (error) {
    res.status(500).json({ message: 'Something went wrong' });
  }
});

app.listen(3000, () => {
  console.log('🚀 Server running on http://localhost:3000');
});
