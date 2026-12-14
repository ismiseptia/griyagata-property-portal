import { body } from 'express-validator';

export const createUserRules = [
  body('name').trim().notEmpty().withMessage('Nama lengkap wajib diisi'),
  body('email').trim().isEmail().withMessage('Email tidak valid'),
  body('phone').trim().optional({ nullable: true }).isMobilePhone('id-ID').withMessage('Nomor telepon tidak valid'),
  body('role').trim().notEmpty().withMessage('Role pengguna wajib dipilih'),
];

export const updateUserRules = [
  body('name').trim().optional().notEmpty().withMessage('Nama lengkap tidak boleh kosong'),
  body('email').trim().optional().isEmail().withMessage('Email tidak valid'),
  body('phone').trim().optional({ nullable: true }).isMobilePhone('id-ID').withMessage('Nomor telepon tidak valid'),
  body('role').trim().optional().notEmpty().withMessage('Role pengguna wajib diisi'),
];
