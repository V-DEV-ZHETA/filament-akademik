buat# TODO: Integrate Attendance System with Lesson Schedule

## Current System Analysis
- Attendance table has: siswa_id, mapel_id, guru_id, tanggal, status, keterangan
- Schedule table has: kelas_id, mapel_id, guru_id, hari, jam_mulai, jam_selesai, ruangan
- Migration exists to add jadwal_id to absensis table

## Tasks
- [x] Update Absensi model to properly handle jadwal_id relationship
- [x] Modify AbsensiResource form to use jadwal selection instead of separate mapel/guru
- [x] Configure AbsensiResource to display attendance data with proper teacher-specific filtering
- [x] Update filtering logic so each teacher can only see attendance records for their assigned subjects
- [x] Modify manual attendance creation to restrict teachers to their assigned subjects only
- [x] Fix SQL errors in table filters and sorting for jadwal relationships
- [ ] Create automated attendance creation for scheduled lessons
- [ ] Update attendance queries to filter by schedule
- [ ] Add bulk attendance marking for entire class sessions
- [ ] Update attendance reports to show per-lesson attendance
- [ ] Test the integrated system
