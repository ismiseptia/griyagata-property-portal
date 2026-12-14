import { Router } from 'express';
import { validationResult } from 'express-validator';
import pool from '../config/db.js';
import { requireAuth, requireAdmin } from '../middleware/auth.js';
import { createUserRules, updateUserRules } from '../validation/user.js';
import { generateCsv } from '../utils/csv.js';

const router = Router();
router.use(requireAuth, requireAdmin);

router.get('/', async (req, res, next) => {
  const { search = '', page = 1, limit = 10, sort = 'created_at', order = 'DESC' } = req.query;
  const offset = (Number(page) - 1) * Number(limit);

  try {
    const filter = `%${search}%`;
    const [users] = await pool.query(
      `SELECT id, name, email, phone, role, status, created_at FROM users
       WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR role LIKE ?
       ORDER BY ${sort === 'name' ? 'name' : sort === 'email' ? 'email' : 'created_at'} ${order === 'ASC' ? 'ASC' : 'DESC'}
       LIMIT ? OFFSET ?`,
      [filter, filter, filter, filter, Number(limit), offset]
    );
    const [[{ total }]] = await pool.query(
      `SELECT COUNT(*) AS total FROM users WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR role LIKE ?`,
      [filter, filter, filter, filter]
    );
    res.json({ data: users, pagination: { page: Number(page), limit: Number(limit), total } });
  } catch (error) {
    next(error);
  }
});

router.get('/export', async (req, res, next) => {
  try {
    const [users] = await pool.query('SELECT id, name, email, phone, role, status, created_at FROM users ORDER BY created_at DESC');
    const csv = generateCsv(users, ['id', 'name', 'email', 'phone', 'role', 'status', 'created_at']);
    res.setHeader('Content-Type', 'text/csv');
    res.setHeader('Content-Disposition', 'attachment; filename="users-export.csv"');
    res.send(csv);
  } catch (error) {
    next(error);
  }
});

router.post('/', createUserRules, async (req, res, next) => {
  const errors = validationResult(req);
  if (!errors.isEmpty()) return res.status(422).json({ errors: errors.array() });

  const { name, email, phone, role } = req.body;
  try {
    const [exists] = await pool.query('SELECT id FROM users WHERE email = ? LIMIT 1', [email]);
    if (exists.length) {
      return res.status(409).json({ message: 'Email pengguna sudah terdaftar' });
    }

    const [result] = await pool.query(
      'INSERT INTO users (name, email, phone, role, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
      [name, email, phone || '', role, 'active']
    );
    res.status(201).json({ id: result.insertId, name, email, phone, role, status: 'active' });
  } catch (error) {
    next(error);
  }
});

router.get('/:id', async (req, res, next) => {
  try {
    const [rows] = await pool.query('SELECT id, name, email, phone, role, status, created_at FROM users WHERE id = ? LIMIT 1', [req.params.id]);
    if (!rows.length) return res.status(404).json({ message: 'Pengguna tidak ditemukan' });
    res.json(rows[0]);
  } catch (error) {
    next(error);
  }
});

router.put('/:id', updateUserRules, async (req, res, next) => {
  const errors = validationResult(req);
  if (!errors.isEmpty()) return res.status(422).json({ errors: errors.array() });

  const { name, email, phone, role, status } = req.body;
  try {
    const [rows] = await pool.query('SELECT id FROM users WHERE id = ? LIMIT 1', [req.params.id]);
    if (!rows.length) return res.status(404).json({ message: 'Pengguna tidak ditemukan' });

    await pool.query(
      'UPDATE users SET name = COALESCE(?, name), email = COALESCE(?, email), phone = COALESCE(?, phone), role = COALESCE(?, role), status = COALESCE(?, status) WHERE id = ?',
      [name, email, phone, role, status, req.params.id]
    );
    res.json({ message: 'Data pengguna berhasil diperbarui' });
  } catch (error) {
    next(error);
  }
});

router.delete('/:id', async (req, res, next) => {
  try {
    const [rows] = await pool.query('SELECT id FROM users WHERE id = ? LIMIT 1', [req.params.id]);
    if (!rows.length) return res.status(404).json({ message: 'Pengguna tidak ditemukan' });
    await pool.query('DELETE FROM users WHERE id = ?', [req.params.id]);
    res.json({ message: 'Pengguna berhasil dihapus' });
  } catch (error) {
    next(error);
  }
});

export default router;
