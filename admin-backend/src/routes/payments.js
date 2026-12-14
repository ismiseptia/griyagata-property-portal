import { Router } from 'express';
import pool from '../config/db.js';
import { requireAuth, requireAdmin } from '../middleware/auth.js';

const router = Router();
router.use(requireAuth, requireAdmin);

router.get('/', async (req, res, next) => {
  const { status = '', page = 1, limit = 12, search = '' } = req.query;
  const offset = (Number(page) - 1) * Number(limit);
  const searchTerm = `%${search}%`;

  const whereClauses = ['1=1'];
  const params = [];
  if (status) {
    whereClauses.push('status = ?');
    params.push(status);
  }
  if (search) {
    whereClauses.push('(transaction_id LIKE ? OR user_name LIKE ? OR email LIKE ?)');
    params.push(searchTerm, searchTerm, searchTerm);
  }

  try {
    const [rows] = await pool.query(
      `SELECT id, transaction_id, user_name, email, amount, status, payment_method, created_at FROM payments WHERE ${whereClauses.join(' AND ')} ORDER BY created_at DESC LIMIT ? OFFSET ?`,
      [...params, Number(limit), offset]
    );
    const [[{ total }]] = await pool.query(
      `SELECT COUNT(*) AS total FROM payments WHERE ${whereClauses.join(' AND ')}`,
      params
    );

    const [statusCounts] = await pool.query(
      'SELECT status, COUNT(*) AS count FROM payments GROUP BY status'
    );

    res.json({ data: rows, pagination: { page: Number(page), limit: Number(limit), total }, statusCounts });
  } catch (error) {
    next(error);
  }
});

router.get('/summary', async (req, res, next) => {
  try {
    const [summary] = await pool.query(
      `SELECT
        SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) AS total_paid,
        SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) AS total_pending,
        SUM(CASE WHEN status = 'failed' THEN amount ELSE 0 END) AS total_failed,
        COUNT(*) AS total_transactions
      FROM payments`
    );
    res.json(summary[0] || { total_paid: 0, total_pending: 0, total_failed: 0, total_transactions: 0 });
  } catch (error) {
    next(error);
  }
});

export default router;
