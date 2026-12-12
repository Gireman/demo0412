<?php

namespace app\models;

use yii\web\IdentityInterface;
use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password_hash
 * @property string $phone
 * @property int $role_id
 *
 * @property Rental[] $rentals
 * @property Role $role
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'password_hash', 'phone'], 'required'],
            [['role_id'], 'integer'],
            [['email', 'password_hash'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['password_hash'], 'string', 'min' => 6],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['role_id'], 'integer'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::className(), 'targetAttribute' => ['role_id' => 'id']],
            [['role_id'], 'default', 'value' => 2],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'password_hash' => 'Password',
            'phone' => 'Phone',
            'role_id' => 'Role ID',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::className(), ['id' => 'role_id']);
    }

    public static function findIdentity($id)
{
    return static::findOne($id);
}

public static function findIdentityByAccessToken($token, $type = null)
{
    return null; // токены не используем
}

public function getId()
{
    return $this->id;
}

public function getAuthKey()
{
    return null; // поле auth_key в таблице отсутствует
}

public function validateAuthKey($authKey)
{
    return false;
}

public function validatePassword($password)
{
    if ($this->password_hash === $password) return $this->password_hash === $password;
    else return Yii::$app->security->validatePassword($password, $this->password_hash);   
}

public static function findByEmail($email)
{
    return static::findOne(['email' => $email]);
}

public function register()
{
    if ($this->validate()) {
        $this->password_hash = Yii::$app->security->generatePasswordHash($this->password_hash); // Хэшируем пароль
        return $this->save(false); // Сохраняем пользователя без повторной валидации
    }
    return false;
}

public function isAdmin()
{
    return $this->role_id == 1; // id роли администратора
}

}
