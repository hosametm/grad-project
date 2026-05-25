<?php
/**
 * User Model
 * 
 * Handles user-related database operations including authentication.
 */

require_once __DIR__ . '/Model.php';

class User extends Model
{
    protected string $table = 'users';
    
    /**
     * Find a user by email
     * 
     * @param string $email The email address
     * @return array|null The user or null if not found
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findOneBy('email', $email);
    }
    
    /**
     * Authenticate a user
     * 
     * @param string $email The email address
     * @param string $password The plain text password
     * @return array|null The user data if authenticated, null otherwise
     */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            // Remove password from returned data
            unset($user['password']);
            return $user;
        }
        
        return null;
    }
    
    /**
     * Create a new user with hashed password
     * 
     * @param array $data User data including plain text password
     * @return int|false The new user ID or false on failure
     */
    public function createUser(array $data): int|false
    {
        // Hash the password
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->create($data);
    }
    
    /**
     * Get all students
     * 
     * @return array Array of student records
     */
    public function getAllStudents(): array
    {
        $sql = "SELECT id, name, email, max_credits, created_at 
                FROM {$this->table} 
                WHERE role = 'student' 
                ORDER BY name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all admins
     * 
     * @return array Array of admin records
     */
    public function getAllAdmins(): array
    {
        return $this->findBy('role', 'admin');
    }
    
    /**
     * Get the total credits a student is enrolled in
     * 
     * @param int $studentId The student ID
     * @return int Total enrolled credits
     */
    public function getEnrolledCredits(int $studentId): int
    {
        $sql = "SELECT COALESCE(SUM(c.credits), 0) as total_credits
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = :student_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        return (int) $stmt->fetch()['total_credits'];
    }
    
    /**
     * Get remaining available credits for a student
     * 
     * @param int $studentId The student ID
     * @return int Remaining credits
     */
    public function getRemainingCredits(int $studentId): int
    {
        $user = $this->find($studentId);
        if (!$user) {
            return 0;
        }
        
        $enrolledCredits = $this->getEnrolledCredits($studentId);
        return max(0, $user['max_credits'] - $enrolledCredits);
    }
    
    /**
     * Count students
     * 
     * @return int Number of students
     */
    public function countStudents(): int
    {
        return $this->countBy('role', 'student');
    }
    
    /**
     * Count admins
     * 
     * @return int Number of admins
     */
    public function countAdmins(): int
    {
        return $this->countBy('role', 'admin');
    }
    
    /**
     * Update user password
     * 
     * @param int $userId The user ID
     * @param string $newPassword The new plain text password
     * @return bool True on success
     */
    public function updatePassword(int $userId, string $newPassword): bool
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($userId, ['password' => $hashedPassword]);
    }
    
    /**
     * Check if email exists (for validation)
     * 
     * @param string $email The email to check
     * @param int|null $excludeId User ID to exclude (for updates)
     * @return bool True if email exists
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetch()['count'] > 0;
    }
}
