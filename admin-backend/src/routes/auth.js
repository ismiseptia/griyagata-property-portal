import { Router } from 'express';
import { body, validationResult } from 'express-validator';
import bcrypt from 'bcryptjs';
import jwt from 'jsonwebtoken';
import pool from '../config/db.js';
import dotenv from 'dotenv';

dotenv.config();
const router = Router();
const secret = process.env.JWT_SECRET || 'secret_admin_token';
const expiresIn = process.env.JWT_EXPIRES_IN || '2h';

router.post(
  '/login',
  body('email').trim().notEmpty().withMessage('Email / username wajib diisi'),
  body('password').trim().notEmpty().withMessage('Password wajib diisi'),
  async (req, res, next) => {
    const errors = validationResult(req);
    if (!errors.isEmpty()) {
      return res.status(422).json({ errors: errors.array() });
    }

    const { email, password } = req.body;
    try {
      const [rows] = await pool.query(
        'SELECT id, username, email, password_hash, role, full_name FROM admin_users WHERE email = ? OR username = ? LIMIT 1',
        [email, email]
      );
      const admin = rows[0];
      if (!admin) {
        return res.status(401).json({ message: 'Akun admin tidak ditemukan' });
      }

      const isValid = await bcrypt.compare(password, admin.password_hash);
      if (!isValid) {
        return res.status(401).json({ message: 'Kata sandi salah' });
      }

      const token = jwt.sign(
        { id: admin.id, username: admin.username, email: admin.email, role: admin.role },
        secret,
        { expiresIn }
      );

      res.json({ token, admin: { id: admin.id, username: admin.username, email: admin.email, role: admin.role, full_name: admin.full_name } });
    } catch (error) {
      next(error);
    }
  }
);

export default router;
