import { Router } from 'express';
import pool from '../config/db.js';
import { requireAuth, requireAdmin } from '../middleware/auth.js';

const router = Router();
router.use(requireAuth, requireAdmin);

router.get('/', async (req, res, next) => {
  try {
    const [[usersCount]] = await pool.query('SELECT COUNT(*) AS total_users FROM users');
    const [[transactionsCount]] = await pool.query('SELECT COUNT(*) AS total_transactions FROM transactions');
    const [[revenueTotal]] = await pool.query(`SELECT SUM(amount) AS total_revenue FROM payments WHERE status = 'paid'`);

    const [monthly] = await pool.query(
      `SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(amount) AS revenue
       FROM payments WHERE status = 'paid'
       GROUP BY month ORDER BY month ASC LIMIT 12`
    );

    res.json({
      totalUsers: usersCount.total_users || 0,
      totalTransactions: transactionsCount.total_transactions || 0,
      totalRevenue: Number(revenueTotal.total_revenue || 0),
      monthlyRevenue: monthly.map((item) => ({ month: item.month, revenue: Number(item.revenue) }))
    });
  } catch (error) {
    next(error);
  }
});

export default router;
